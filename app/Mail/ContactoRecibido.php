<?php
// app/Mail/ContactoRecibido.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactoRecibido extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($request)
    {
        $this->data = $request;
    }

    public function build()
    {
        return $this->subject('Nuevo Contacto - Tu Hogar Cerámica')
            ->view('emails.contactar')
            ->with([
                'nombre'   => $this->data->nombre,
                'telefono' => $this->data->telefono,
                'email'    => $this->data->email ?? 'No proporcionado',
                'asunto'   => $this->data->asunto,
                'mensaje'  => $this->data->mensaje,
            ]);
    }
}
