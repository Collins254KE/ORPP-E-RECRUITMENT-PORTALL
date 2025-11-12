<?php

namespace App\Mail;

use App\Models\User;
use App\Models\JobListing;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShortlistedApplicantMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public ?JobListing $job; // Nullable, so email can still be sent even if job not found

    /**
     * Create a new message instance.
     *
     * @param User $user
     * @param JobListing|null $job
     */
    public function __construct(User $user, ?JobListing $job = null)
    {
        $this->user = $user;
        $this->job = $job;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Congratulations! You have been shortlisted',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.shortlisted',
            with: [
                'user' => $this->user,
                'job' => $this->job,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
