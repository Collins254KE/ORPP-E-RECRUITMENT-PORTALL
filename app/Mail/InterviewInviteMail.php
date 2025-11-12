<?php

namespace App\Mail;

use App\Models\User;
use App\Models\JobListing;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterviewInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public ?JobListing $job;
    public ?string $interviewDate;
    public ?string $interviewTime;

    /**
     * Create a new message instance.
     *
     * @param User $user
     * @param JobListing|null $job
     * @param string|null $interviewDate
     * @param string|null $interviewTime
     */
    public function __construct(User $user, ?JobListing $job = null, ?string $interviewDate = null, ?string $interviewTime = null)
    {
        $this->user = $user;
        $this->job = $job;
        $this->interviewDate = $interviewDate;
        $this->interviewTime = $interviewTime;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Interview Invitation',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.interview_invite',
            with: [
                'user' => $this->user,
                'job' => $this->job,
                'interviewDate' => $this->interviewDate,
                'interviewTime' => $this->interviewTime,
            ]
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
