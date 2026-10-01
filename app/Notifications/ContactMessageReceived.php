<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactMessageReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $message) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $m = $this->message;

        return (new MailMessage)
            ->subject("New message from {$m->name}: {$m->topic}")
            ->replyTo($m->email, $m->name)
            ->line("**From:** {$m->name} ({$m->email})")
            ->line("**Topic:** {$m->topic}")
            ->line("**When:** {$m->timing}")
            ->line($m->message);
    }
}
