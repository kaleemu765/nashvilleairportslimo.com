<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class ContactUsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Define the email envelope (metadata like subject/from).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: config('mail.from.address'),
            replyTo: [
                new Address($this->data['email'], $this->data['fname'] . ' ' . $this->data['lname']),
            ],
            subject: 'New Contact Mail From ' . $this->data['fname']
        );
    }

    /**
     * Define the email content (body).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact_mail_template',
            with: ['data' => $this->data]
        );
    }
}
