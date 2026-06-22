<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdmissionFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array   $formData,
        public ?string $photoPath    = null,
        public ?string $documentPath = null
    ) {}

    public function envelope(): Envelope
    {
        $name = $this->formData['name'] ?? 'Student';
        return new Envelope(subject: "New Admission Application – {$name}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admission',
            with: ['formData' => $this->formData]
        );
    }

    public function attachments(): array
    {
        $attachments = [];

        if ($this->photoPath) {
            $fullPath = storage_path('app/' . $this->photoPath);
            if (file_exists($fullPath)) {
                $attachments[] = Attachment::fromPath($fullPath)
                    ->as('student_photo.' . pathinfo($fullPath, PATHINFO_EXTENSION));
            }
        }

        if ($this->documentPath) {
            $fullPath = storage_path('app/' . $this->documentPath);
            if (file_exists($fullPath)) {
                $attachments[] = Attachment::fromPath($fullPath)
                    ->as('student_document.' . pathinfo($fullPath, PATHINFO_EXTENSION));
            }
        }

        return $attachments;
    }
}
