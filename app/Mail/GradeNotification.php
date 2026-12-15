<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GradeNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $student;

    public $grade;

    public $assignment;

    public function __construct($student = null, $grade = null, $assignment = null)
    {
        $this->student = $student;
        $this->grade = $grade;
        $this->assignment = $assignment;
    }

    public function envelope(): Envelope
    {
        $title = $this->assignment->title ?? 'Your assignment';

        return new Envelope(
            subject: 'Grade posted: '.$title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.grade-notification',
            with: [
                'student' => $this->student,
                'grade' => $this->grade,
                'assignment' => $this->assignment,
                'url' => url('/dashboard'),
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
