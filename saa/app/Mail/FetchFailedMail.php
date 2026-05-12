<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Company;
use App\Models\User;

class FetchFailedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Company $company;
    public User $user;
    public string $errorMessage;

    public function __construct(Company $company, User $user, string $errorMessage)
    {
        $this->company = $company;
        $this->user = $user;
        $this->errorMessage = $errorMessage;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Transaction Fetch Failed: ' . $this->company->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: implode('', [
                '<div style="font-family:sans-serif;color:#333;line-height:1.5;">',
                '<h2 style="color:#d32f2f">Fetch Failed</h2>',
                '<p>The transaction fetch for company <strong>' . e($this->company->name) . '</strong> has failed.</p>',
                '<p><strong>Error Details:</strong> ' . e($this->errorMessage) . '</p>',
                '<p>Please check your Exact connection or contact support.</p>',
                '</div>'
            ])
        );
    }
}
