<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class WaitlistSlotAvailable extends Mailable
{
    public $waitlist;
public $appointment;

public function __construct($waitlist,$appointment)
{
    $this->waitlist=$waitlist;
    $this->appointment=$appointment;
}

public function build()
{
    return $this
        ->subject('🎉 A slot is available!')
        ->view('email.waitlist-slot');
}
}
