<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $status;
    public $role;
    public $reason;
    public $childData;

    /**
     * Create a new message instance.
     */
    public function __construct($status, $role, $reason = null, $childData = [])
    {
        $this->status = $status;
        $this->role = $role;
        $this->reason = $reason;
        $this->childData = $childData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->status === 'active' ? 'Account Approved' : 'Application Status Update';
        if ($this->role === 'parent' && $this->status === 'active') {
            $subject = 'Specialist Request Approved';
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.status-notification',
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
