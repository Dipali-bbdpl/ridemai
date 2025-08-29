<?php

namespace Modules\AuthManagement\Http\Controllers\Web\New\Admin\Auth;

use App\Http\Controllers\BaseController;
use App\Service\BaseServiceInterface;
use Brian2694\Toastr\Facades\Toastr;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Modules\BusinessManagement\Service\Interface\ExternalConfigurationServiceInterface;
use Modules\UserManagement\Service\Interface\EmployeeServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Request as FacadeRequest;
use Modules\AuthManagement\Mail\SendOtpMail;

class LoginController extends BaseController
{
    protected $employeeService;
    protected $externalConfigurationService;

    public function __construct(EmployeeServiceInterface $employeeService, ExternalConfigurationServiceInterface $externalConfigurationService)
    {
        parent::__construct($employeeService);
        $this->employeeService = $employeeService;
        $this->externalConfigurationService = $externalConfigurationService;
        $this->middleware(function ($request, $next) {
            if (auth()->check()) {
                return redirect(route('admin.dashboard'));
            }
            return $next($request);
        })->except('logout');
    }

    /**
     * @return Renderable
     */

    public function loginView(): Renderable
    {
        return view('authmanagement::login');
    }
    

    public function login(Request $request)
    {
        try {
            $user = $this->employeeService->findOneBy(criteria: ['email' => $request['email']]);
        } catch (\Exception $e) {
            Toastr::error(NO_DATA_200['message']);
            return back();
        }
        $recaptcha = businessConfig('recaptcha')?->value;
        if (isset($recaptcha) && $recaptcha['status'] == 1 && !$request?->set_default_captcha) {
            $request->validate([
                'g-recaptcha-response' => [
                    function ($attribute, $value, $fail) {
                        $secret_key = businessConfig('recaptcha')?->value['secret_key'];
                        $response = $value;

                        $gResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                            'secret' => $secret_key,
                            'response' => $value,
                            'remoteip' => \request()->ip(),
                        ]);

                        if (!$gResponse->successful()) {
                            $fail(translate('ReCaptcha Failed'));
                        }
                    },
                ],
            ]);
        } else {
            if (strtolower($request->default_captcha_value) != strtolower(Session('default_captcha_code'))) {
                Session::forget('default_captcha_code');
                return back()->withErrors(translate('Captcha Failed'));
            }
        }

        if (isset($user) && Hash::check($request['password'], $user->password)) {
            if (($user && $user?->role?->is_active) || $user->user_type === 'super-admin') {
                if (auth()->attempt(['email' => $request['email'], 'password' => $request['password']])) {
                    Toastr::success(AUTH_LOGIN_200['message']);
                    return redirect()->route('admin.dashboard');
                }
            }
            Toastr::error(ACCOUNT_DISABLED['message']);
            return back();
        }
        Toastr::error(AUTH_LOGIN_401['message']);
        return back();
    }

    public function externalLoginFromMart(Request $request)
    {
        $martToken = $this->externalConfigurationService->findOneBy(['key' => 'mart_token'])?->value ?? null;
        $systemSelfToken = $this->externalConfigurationService->findOneBy(['key' => 'system_self_token'])?->value ?? null;
        $martBaseUrl = $this->externalConfigurationService->findOneBy(['key' => 'mart_base_url'])?->value ?? null;
        if ($martToken == $request->mart_token && $martBaseUrl == $request->mart_base_url && $systemSelfToken == $request->drivemond_token) {
            $user = $this->employeeService->findOneBy(criteria: ['user_type' => 'super-admin']);
            if (isset($user)) {
                if (($user && $user?->role?->is_active) || $user->user_type === 'super-admin') {
                    if (Auth::loginUsingId($user->id)) {
                        Toastr::success(AUTH_LOGIN_200['message']);
                        return redirect()->route('admin.dashboard');
                    }
                }
                Toastr::error(ACCOUNT_DISABLED['message']);
                return back();
            }
        }
        Toastr::error(AUTH_LOGIN_401['message']);
        return back();
    }

    public function logout()
    {
        if (auth()->user()) {
            auth()->guard('web')->logout();
            Toastr::success(AUTH_LOGOUT_200['message']);
            return redirect(route('admin.auth.login'));
        }
        return redirect()->back();
    }
    public function captcha($tmp): void
    {

        $phrase = new PhraseBuilder;
        $code = $phrase->build(4);
        $builder = new CaptchaBuilder($code, $phrase);
        $builder->setBackgroundColor(220, 210, 230);
        $builder->setMaxAngle(25);
        $builder->setMaxBehindLines(0);
        $builder->setMaxFrontLines(0);
        $builder->build($width = 100, $height = 40, $font = null);
        $phrase = $builder->getPhrase();

        if (Session::has('default_captcha_code')) {
            Session::forget('default_captcha_code');
        }
        Session::put('default_captcha_code', $phrase);
        header("Cache-Control: no-cache, must-revalidate");
        header("Content-Type:image/jpeg");
        $builder->output();
    }



    //Company 
     public function showLoginForm()
    {
       
        return view('company::auth.company-login');
    }


    public function showregisterForm(): Renderable
    {
        
        return view('company::auth.company-register');
        
    }


    public function companyLogin(Request $request)
{
   
     $credentials = $request->only('email', 'password');
   
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
 
    $user = user::where('email', $request->email)
        ->where('user_type', 'company') // Make sure it's a company user
        ->first();
   if (!$user) {
        Toastr::error('Invalid credentials.');
      
        return redirect()->route('company.auth.login');
    }

    // ⛔ Block if hit limit exceeded
    $hitLimit = (int)(businessConfig('maximum_login_hit')?->value ?? 5);
    $blockTime = (int)(businessConfig('temporary_login_block_time')?->value ?? 60);

    if ($user->is_temp_blocked && $user->blocked_at) {
        $secondsPassed = Carbon::parse($user->blocked_at)->diffInSeconds();
        if ($secondsPassed <= $blockTime) {
            $remaining = $blockTime - $secondsPassed;
            Toastr::error("Too many failed attempts. Try again after {$remaining} seconds.");
            return back()->withInput();
        } else {
            $user->failed_attempt = 0;
            $user->is_temp_blocked = 0;
            $user->blocked_at = null;
            $user->save();
        }
    }


    // ❌ Invalid password
    if (!Hash::check($request->password, $user->password)) {
        $user->failed_attempt += 1;

        if ($user->failed_attempt >= $hitLimit) {
            $user->is_temp_blocked = 1;
            $user->blocked_at = now();
        }

        $user->save();
        Toastr::error('Invalid credentials.');
        return back()->withInput();
    }

    // ✅ Check approval status before login
    if ($user->company_request_status === 'pending') {
        Toastr::success('Registration successful! Waiting for admin approval.');
        session()->flash('pending_approval', true);
        return redirect()->route('company.auth.login');
    }

    if ($user->company_request_status === 'denied') {
        Toastr::error('Your company registration was denied. Please contact support.');
        session()->flash('denied_company', true);
        return redirect()->route('company.auth.login');
    }
  
    // ✅ Password valid - reset attempt data
    $user->failed_attempt = 0;
    $user->is_temp_blocked = 0;
    $user->blocked_at = null;
    $user->save();
  
    // ✅ Send OTP
    $this->sendOtpToClient($user, null, 'login');

    // ✅ Show OTP input on same page
    session([
        'show_otp_form' => true,
        'otp_email' => $user->email,
    ]);

    Toastr::success('OTP sent to your email. Please enter it to verify.');
    return back();
}

  public function resendOtp(Request $request)
{
    // ✅ Get email from query or session
    $email = $request->query('email') ?? session('otp_email');

    if (!$email) {
        Toastr::error('Missing email to resend OTP.');
        return back();
    }

    // ✅ Generate 6-digit OTP
    $otp = rand(100000, 999999);

    // ✅ Save OTP in `otp_verifications` table (or create if not exist)
    DB::table('otp_verifications')->updateOrInsert(
        ['phone_or_email' => $email],
        [
            'otp' => $otp,
            'is_temp_blocked' => 0,
            'failed_attempt' => 0,
            'blocked_at' => null,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    // ✅ Send OTP email (Mail class must exist)
    Mail::to($email)->send(new SendOtpMail($otp, 'registration'));

    // ✅ Update session to show OTP input form again
    session()->put('otp_email', $email);
    session()->put('show_otp_form', true);

    Toastr::success('OTP resent to your email.');
    return back();
}


    public function showOtpForm(Request $request)
    {
        $email = $request->query('email');
        return view('company::auth.otp-verify', compact('email'));
    }
   
public function verifyOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp' => 'required|numeric',
        'otp_type' => 'required|in:registration,login',
    ]);

    $email = $request->email;
    $inputOtp = $request->otp;
    $otpType = $request->otp_type;

    $otpRecord = DB::table('otp_verifications')->where('phone_or_email', $email)->first();

    if (!$otpRecord || now()->gt($otpRecord->expires_at)) {
        Toastr::error('Invalid or expired OTP.');
        return back()->withInput();
    }

    if ($otpRecord->is_temp_blocked && now()->diffInMinutes($otpRecord->blocked_at) < 10) {
        $waitTime = 10 - now()->diffInMinutes($otpRecord->blocked_at);
        Toastr::error("Too many attempts. Try again after {$waitTime} minutes.");
        return back()->withInput();
    }

    if ($inputOtp != $otpRecord->otp) {
        DB::table('otp_verifications')->where('phone_or_email', $email)->update([
            'failed_attempt' => $otpRecord->failed_attempt + 1,
            'is_temp_blocked' => $otpRecord->failed_attempt + 1 >= 5 ? 1 : 0,
            'blocked_at' => $otpRecord->failed_attempt + 1 >= 5 ? now() : null,
            'updated_at' => now(),
        ]);
        Toastr::error('Invalid OTP');
        return back()->withInput();
    }

    // ✅ OTP matched
    DB::table('otp_verifications')->where('phone_or_email', $email)->delete();

    if ($otpType === 'login') {
        $company = User::where('email', $email)->first();
        if ($company) {
            Auth::guard('company')->login($company);
            Toastr::success('Login successful');
            return redirect()->route('company.dashboard');
        } else {
            Toastr::error('Company not found.');
            return back();
        }
    }

    if ($otpType === 'registration') {
        $data = session('register_data');

        if (!$data || $data['email'] !== $email) {
            Toastr::error('Invalid session. Please register again.');
            return redirect()->route('company.auth.register');
        }

        $company = User::create($data);
        Auth::guard('company')->login($company);

        session()->forget(['register_data', 'otp_email', 'show_otp_form']);

     Toastr::success('Registration successful! Waiting for admin approval.');
session()->flash('pending_approval', true);
return redirect()->route('company.auth.login');

    }

    Toastr::error('Something went wrong.');
    return back();
}





  public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'business_address' => 'required|string|max:255',
            'other_documents' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'tin_number' => 'required|string|max:50',
            'fleet_type' => 'required|in:taxi,lh_vehicle,both',
            'password' => 'required|string|min:6|confirmed',
        ]);

 if ($request->hasFile('other_documents')) {
        $file = $request->file('other_documents');
        $timestamp = time();
        $originalName = str_replace(' ', '_', $file->getClientOriginalName());
        $filename = $timestamp . '_' . $originalName;

        $file->storeAs('public/business/business_registration_document', $filename);

        $data['other_documents'] = $filename;
    }
        session([
            'register_data' => [
                'first_name' => $request->first_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'business_address' => $request->business_address,
                'other_documents' => $filename,
                'tin_number' => $request->tin_number,
                'fleet_type' => $request->fleet_type,
                'password' => bcrypt($request->password),
                'user_type' => 'company',
                'is_active' => 1,
            ],
            'otp_email' => $request->email,
            'show_otp_form' => true,
        ]);

        $this->sendOtpToClient((object)['email' => $request->email], 'registration');

        Toastr::success('OTP sent to your email for verification.');
        return back();
    }


    public function companyLogout()
    {
        Auth::guard('company')->logout();
        Session::flush();
        Toastr::success('Logged out successfully');
        return redirect()->route('company.auth.login');
    }
    public function sendOtpToClient($user, $type = null, $purpose = 'general')
    {
        $otp = rand(100000, 999999);

        $rawJson = DB::table('business_settings')
            ->where('key_name', EMAIL_CONFIG)
            ->where('settings_type', EMAIL_CONFIG)
            ->value('value');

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

        if (!empty($user->email)) {
            Mail::to($user->email)->send(new SendOtpMail($otp, $purpose));
        }
        $phoneOrEmail = $user->email ?? $user->phone; // or combine both if needed
        // Optional: Save OTP in DB if verifying later
        DB::table('otp_verifications')->updateOrInsert(
            ['phone_or_email' => $phoneOrEmail],
            [
                'otp' => $otp,
                'is_temp_blocked' => 0,
                'failed_attempt' => 0,
                'blocked_at' => null,
                'expires_at' => now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return $otp;
    }


}
