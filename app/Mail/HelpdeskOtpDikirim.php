<?php

namespace App\Mail;

use App\Models\HelpdeskLaporan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HelpdeskOtpDikirim extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public HelpdeskLaporan $laporan, public string $otp) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode verifikasi pengajuan '.$this->laporan->kode,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.helpdesk.otp',
        );
    }
}
