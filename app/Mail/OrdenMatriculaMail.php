<?php

namespace App\Mail;

use App\Models\MatInscripcion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Orden de matrícula virtual con el código para ingresar a la matrícula en línea. */
class OrdenMatriculaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MatInscripcion $ins)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Orden de matrícula {$this->ins->anio} · {$this->ins->nombreNatural()} · Colegio Bilingüe Integral",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.orden-matricula', with: ['ins' => $this->ins]);
    }
}
