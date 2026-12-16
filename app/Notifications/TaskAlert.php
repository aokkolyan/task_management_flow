<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAlert extends Notification
{
    public function __construct(public Task $task, public string $message, public bool $mail = false) {}

    public function via(object $notifiable): array
    {
        return $this->mail ? ['database', 'mail'] : ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return ['task_id' => $this->task->id, 'title' => $this->task->title, 'message' => $this->message];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Task: ' . $this->task->title)
            ->line($this->message)
            ->action('Open task', route('tasks.show', $this->task));
    }
}
