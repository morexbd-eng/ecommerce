<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;
    public $employeeId;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $password, $employeeId)
    {
        $this->user = $user;
        $this->password = $password;
        $this->employeeId = $employeeId;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to ' . config('app.name') . ', - Your Account Details',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.user-welcome',
            with: [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'password' => $this->password,
                'employeeId' => $this->employeeId,
                'phone' => $this->user->detail->phone ?? 'N/A',
                'status' => $this->user->status == 1 ? 'Active' : 'Inactive',
                'loginUrl' => route('login'),            
            ]
        );
    }
}
