<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Task;

class TaskReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $task;

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail']; // You can add 'database' or 'broadcast' if you want
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Task Reminder: ' . $this->task->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have a task scheduled right now:')
            ->line('📝 Task: ' . $this->task->title)
            ->line('📅 Scheduled Time: ' . $this->task->task_time)
            ->line('🧾 Description: ' . ($this->task->description ?? 'No description provided'))
            ->line('Please complete it as soon as possible.')
            ->salutation('— Task Manager System');
    }

    /**
     * Get the array representation of the notification (optional for database notifications).
     */
    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'task_time' => $this->task->task_time,
        ];
    }
}
