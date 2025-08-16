<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Training;

class NeopTrainingFinalizedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $training;

    /**
     * Create a new message instance.
     *
     * @param Training $training
     * @return void
     */
    public function __construct(Training $training)
    {
        $this->training = $training;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('NEOP Training Finalized Notification')
            ->view('emails.neop_training_finalized')
            ->with([
                'training' => $this->training,
            ]);
    }
}
