<?php

namespace App\Mail;

use App\Models\HelpdeskLaporan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HelpdeskLaporanDiterima extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public HelpdeskLaporan $laporan) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengajuan kemitraan '.$this->laporan->kode.' diterima',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.helpdesk.diterima',
        );
    }
}
