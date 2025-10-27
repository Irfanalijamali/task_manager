<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TaskReminderNotification;

class SendTaskNotifications extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tasks:send-notifications';

    /**
     * The console command description.
     */
    protected $description = 'Send task reminders to users at the exact assigned time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Current time
        $now = Carbon::now()->format('Y-m-d H:i');

        // Find all tasks that match the current time
        $tasks = Task::where('task_time', $now)->with('user')->get();

        foreach ($tasks as $task) {
            if ($task->user) {
                // Send notification to the user
                Notification::send($task->user, new TaskReminderNotification($task));

                Log::info("Notification sent to {$task->user->email} for task: {$task->title}");
            }
        }

        $this->info('Task notifications checked successfully.');
    }
}
