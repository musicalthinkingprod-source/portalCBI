<?php

namespace App\Mail;

use App\Models\MatInscripcion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Aviso a la familia: la matrícula quedó autorizada y ya puede venir al colegio a firmar. */
class FirmaMatriculaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MatInscripcion $ins)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Matrícula {$this->ins->anio} autorizada · {$this->ins->nombreNatural()} · ya puede venir a firmar",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.firma-matricula', with: ['ins' => $this->ins]);
    }
}
