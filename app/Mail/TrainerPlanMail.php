<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TrainerPlanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $memberName;
    public $filePath;

    public function __construct($memberName, $filePath)
    {
        $this->memberName = $memberName;
        $this->filePath = $filePath;
    }

    public function build()
    {
        return $this->subject('Your New Workout/Diet Plan')
                    ->view('emails.trainer_plan')
                    ->attach($this->filePath, [
                        'as' => 'Workout_Plan.pdf',
                        'mime' => 'application/pdf',
                    ]);
    }
}
