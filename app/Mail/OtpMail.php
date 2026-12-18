<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    private const ACTION_META = [
        'update_email' => [
            'subject'  => '[GameVault] Kode OTP Ganti Email',
            'headline' => 'Kode OTP Ganti Email',
            'purpose'  => 'penggantian alamat email',
        ],
        'update_password' => [
            'subject'  => '[GameVault] Kode OTP Ganti Password',
            'headline' => 'Kode OTP Ganti Password',
            'purpose'  => 'perubahan password akun',
        ],
        'update_pin' => [
            'subject'  => '[GameVault] Kode OTP Ganti PIN',
            'headline' => 'Kode OTP Ganti PIN',
            'purpose'  => 'perubahan PIN keamanan',
        ],
        'forgot_pin' => [
            'subject'  => '[GameVault] Kode OTP Reset PIN',
            'headline' => 'Kode OTP Reset PIN',
            'purpose'  => 'reset PIN keamanan',
        ],
    ];

    public string $headline;
    public string $purpose;
    private string $mailSubject;

    public function __construct(
        public string $code,
        public string $email,
        public string $type = 'update_email'
    ) {
        $meta = self::ACTION_META[$this->type] ?? [
            'subject'  => '[GameVault] Kode OTP Verifikasi Akun',
            'headline' => 'Kode OTP Anda',
            'purpose'  => 'verifikasi keamanan',
        ];
        $this->mailSubject = $meta['subject'];
        $this->headline = $meta['headline'];
        $this->purpose = $meta['purpose'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->mailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
        );
    }
}
