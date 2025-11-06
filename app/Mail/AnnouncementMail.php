<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectLine;
    public $messageBody;
    public $userName;

    public function __construct($subjectLine, $messageBody, $userName = null)
    {
        $this->subjectLine = $subjectLine;
        $this->messageBody = $messageBody;
        $this->userName = $userName;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
                    ->view('emails.announcement')
                    ->with([
                        'messageBody' => $this->messageBody,
                    ]);
    }
}
