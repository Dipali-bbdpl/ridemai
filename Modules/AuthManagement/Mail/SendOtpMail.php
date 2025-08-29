<?php
namespace Modules\AuthManagement\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $purpose;

    public function __construct($otp, $purpose = 'general')
    {
        $this->otp = $otp;
        $this->purpose = $purpose;
    }

    public function build()
    {
        return $this->subject($this->generateSubject())
            ->view('authmanagement::emails.otp')
            ->with([
                'otp' => $this->otp,
                'purpose' => $this->purpose
            ]);
    }

    private function generateSubject(): string
    {
        return match ($this->purpose) {
            'login' => 'Login Verification Code',
            'register' => 'Registration OTP Code',
            'forgot_password' => 'Password Reset OTP Code',
            'login_with_otp'=> 'Login OTP Code',
            default => 'Your OTP Code'
        };
    }
}
