<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationCitasmedicas extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $usuario;
    public function __construct($usuario)
    {
        //
        $this->usuario = $usuario;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Notification Citasmedicas',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $usuario=$this->usuario;
        // return new Content(
        //     htmlString: "<h1>Notificación de Citas Médicas</h1><p>Este es un mensaje.</p>",
        // );
        return new Content(
            view: 'cita_notification_correo',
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
