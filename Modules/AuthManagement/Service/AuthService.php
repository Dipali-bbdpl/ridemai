<?php

namespace Modules\AuthManagement\Service;

use App\Service\BaseService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Modules\BusinessManagement\Repository\SettingRepositoryInterface;
use Modules\Gateways\Traits\SmsGateway;
use Modules\UserManagement\Repository\OtpVerificationRepositoryInterface;
use Modules\UserManagement\Repository\UserRepositoryInterface;
use Modules\AuthManagement\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class AuthService extends BaseService implements Interface\AuthServiceInterface
{
    use SmsGateway;

    protected $userRepository;
    protected $otpVerificationRepository;
    protected $settingRepository;

    public function __construct(UserRepositoryInterface $userRepository, OtpVerificationRepositoryInterface $otpVerificationRepository, SettingRepositoryInterface $settingRepository)
    {
        parent::__construct($userRepository);
        $this->userRepository = $userRepository;
        $this->otpVerificationRepository = $otpVerificationRepository;
        $this->settingRepository = $settingRepository;
    }

    public function checkClientRoute($request)
    {
        $input = $request->input('phone_or_email');
        $field = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $userType = str_contains($request->route()?->getPrefix(), 'customer') ? CUSTOMER : DRIVER;

        $user = $this->userRepository->findOneBy(criteria: [
            $field => $input,
            'user_type' => $userType,
        ]);

        return [$user, $field];
    }


    private function generateOtp($user, $otp, $receiver)
    {

        $phone_or_email = $receiver;

        $expires_at = env('APP_MODE') == 'live' ? 3 : 3;

        if ($phone_or_email == $user->phone) {
            $attributes = [
                'phone_or_email' => $user->phone,
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes($expires_at),
            ];
        } elseif ($phone_or_email == $user->email) {
            $attributes = [
                'phone_or_email' => $user->email,
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes($expires_at),
            ];
        }

        $verification = $this->otpVerificationRepository->findOneBy(['phone_or_email' => $user->phone]);
        if ($verification) {
            $verification->delete();
        }
        $this->otpVerificationRepository->create(data: $attributes);
        return $otp;
    }

    public function updateLoginUser(string|int $id, array $data): ?Model
    {
        return $this->userRepository->update(id: $id, data: $data);
    }


    public function sendOtpToClient($user, $type = null, $field = 'phone', $purpose)
    {

        $receiver = $user->$field;

        // 1. OTP logic for trip
        if ($type == 'trip') {
            $otp = env('APP_MODE') == 'live' ? rand(1000, 9999) : '0000';
            if (self::send($user->phone, $otp) == "not_found") {
                return $this->generateOtp($user, '0000', $receiver);
            }
            return $this->generateOtp($user, $otp, $receiver);
        }

        // 2. General OTP
        $otp = rand(100000, 999999);

        $rawJson = DB::table('business_settings')
            ->where('key_name', EMAIL_CONFIG)
            ->where('settings_type', EMAIL_CONFIG)
            ->value('value');  // returns the JSON string or null

        $emailConfig = json_decode($rawJson ?: '[]', true);

        if (!empty($emailConfig)) {
            config([
                'mail.mailers.smtp.transport' => $emailConfig['driver'] ?? 'smtp',
                'mail.mailers.smtp.host' => $emailConfig['host'] ?? '',
                'mail.mailers.smtp.port' => $emailConfig['port'] ?? '',
                'mail.mailers.smtp.encryption' => $emailConfig['encryption'] ?? null,
                'mail.mailers.smtp.username' => $emailConfig['username'] ?? '',
                'mail.mailers.smtp.password' => $emailConfig['password'] ?? '',
                'mail.from.address' => $emailConfig['email_id'] ?? 'no-reply@example.com',
                'mail.from.name' => $emailConfig['mailer_name'] ?? 'App Name',
            ]);
        }

        if (!empty($user->email) && $field != 'phone') {
            Mail::to($user->email)->send(new SendOtpMail($otp, $purpose));
        }
        $dataValues = $this->settingRepository->getBy(['settings_type' => SMS_CONFIG]);

        if (!empty($user->phone && $field != 'email')) {
            if (!empty($dataValues) && method_exists($dataValues, 'where') && $dataValues->where('live_values.status', 1)->isNotEmpty()) {
                self::send($user->phone, $otp);
            }
        }
        return $this->generateOtp($user, $otp, $receiver);
    }

}
