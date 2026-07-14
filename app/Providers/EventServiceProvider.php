<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageFailed;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Support\Facades\Log;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();

        // 📤 Log before mail is sent
        Event::listen(MessageSending::class, function (MessageSending $event) {
            Log::info('📤 Sending mail...', [
                'to' => $this->extractAddresses($event->message->getTo()),
                'subject' => $event->message->getSubject(),
            ]);
        });

        // ✅ Log successful mail send
        Event::listen(MessageSent::class, function (MessageSent $event) {
            Log::info('✅ Mail successfully sent', [
                'to' => $this->extractAddresses($event->message->getTo()),
                'subject' => $event->message->getSubject(),
            ]);
        });

        // ❌ Log failed mail
        Event::listen(MessageFailed::class, function (MessageFailed $event) {
            Log::error('❌ Mail failed to send', [
                'to' => $this->extractAddresses($event->message->getTo()),
                'error' => $event->error ?? 'Unknown error',
            ]);
        });
    }

    /**
     * Extracts readable email addresses from Symfony Address objects.
     */
    protected function extractAddresses($addresses): array
    {
        if (empty($addresses)) {
            return [];
        }

        return collect($addresses)
            ->map(fn($addr) => $addr->getAddress())
            ->values()
            ->toArray();
    }
}
