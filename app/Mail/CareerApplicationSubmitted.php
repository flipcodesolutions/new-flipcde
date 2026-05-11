<?php

namespace App\Mail;

use App\Models\CareerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CareerApplicationSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public CareerApplication $careerApplication
    ) {}

    public function envelope(): Envelope
    {
        $name = $this->careerApplication->full_name;

        return new Envelope(
            subject: 'FlipCode Solutions - New Career Application: ' . $this->careerApplication->position,
            replyTo: [
                new Address($this->careerApplication->email, $name !== '' ? $name : $this->careerApplication->email),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.career-application-submitted',
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        if (empty($this->careerApplication->cv_path)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('public', $this->careerApplication->cv_path),
        ];
    }
}
