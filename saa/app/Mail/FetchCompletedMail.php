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

class FetchCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Company $company;
    public User $user;
    public int $insertedCount;

    public function __construct(Company $company, User $user, int $insertedCount)
    {
        $this->company = $company;
        $this->user = $user;
        $this->insertedCount = $insertedCount;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Transaction Fetch Completed: ' . $this->company->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: implode('', [
                '<div style="font-family:sans-serif;color:#333;line-height:1.5;">',
                '<h2>Fetch Completed</h2>',
                '<p>The transaction fetch for company <strong>' . e($this->company->name) . '</strong> has successfully completed.</p>',
                '<p>A total of <strong>' . number_format($this->insertedCount) . '</strong> transaction lines were imported.</p>',
                '<p><a href="' . config('app.url') . '/companies/' . $this->company->id . '/transactions">View Details on SAA Platform</a></p>',
                '</div>'
            ])
        );
    }
}
