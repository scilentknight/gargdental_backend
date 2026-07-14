<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $messageContent;
    public $recipient;

    public function __construct($recipient, $messageContent = "This is a test mail from Laravel queue.")
    {
        $this->recipient = $recipient;
        $this->messageContent = $messageContent;

        Log::info('📨 TestMail constructed', [
            'to' => $recipient,
            'messageContent' => $messageContent
        ]);
    }

    public function build()
    {
        Log::info('🧱 Building TestMail', [
            'to' => $this->recipient,
            'subject' => 'Test Mail from Laravel',
            'messageContent' => $this->messageContent,
        ]);

        return $this->to($this->recipient)
                    ->subject('Test Mail from Laravel')
                    ->markdown('emails.test')
                    ->with([
                        'messageContent' => $this->messageContent,
                    ]);
    }
}
