<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Contact $contact
    ) {}

    public function envelope(): Envelope
    {
        $name = trim($this->contact->firstName . ' ' . $this->contact->lastName);

        return new Envelope(
            subject: 'FlipCode Solutions - New Contact Form Submission: ' . $this->contact->subject,
            replyTo: [
                new Address($this->contact->email, $name !== '' ? $name : $this->contact->email),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form-submitted',
        );
    }
}
