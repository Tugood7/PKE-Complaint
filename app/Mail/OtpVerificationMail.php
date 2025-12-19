<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code; // Variabel buat nyimpen kodenya biar bisa dipanggil di email

    /**
     * Kita buat "asisten" pengirim email yang bawa kode OTP
     */
    public function __construct($code)
    {
        $this->code = $code;
    }

    /**
     * Atur judul dan pengirim emailnya biar gak disangka spam
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi Akun PKE 🛡️',
        );
    }

    /**
     * Pilh desain tampilan (template) buat isi emailnya
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.otp-verification',
            with: [
                'code' => $this->code, // Kirim kodenya ke tampilan email
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
