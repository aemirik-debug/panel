<?php

namespace App\Mail;

use App\Models\Contact;
use App\Models\SectorRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Contact|SectorRequest|null $submission,
        public ?string $siteLabel = null,
        public string $kind = 'contact',
        public bool $private = false,
    ) {
    }

    public function build(): self
    {
        if ($reply = $this->replyAddress()) {
            $this->replyTo($reply);
        }

        return $this->subject($this->subjectLine())->view('emails.contact-form-submitted');
    }

    public function subjectLine(): string
    {
        return match ($this->kind) {
            'test' => 'MoonPik e-posta bağlantı testi',
            'quote' => 'Yeni proje veya teklif talebi',
            'request' => 'Yeni başvuru veya rezervasyon talebi',
            default => 'Yeni iletişim formu mesajı',
        };
    }

    public function replyAddress(): ?string
    {
        return ! $this->private && filter_var($this->submission?->email, FILTER_VALIDATE_EMAIL) ? $this->submission->email : null;
    }
}
