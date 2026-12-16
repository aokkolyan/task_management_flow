<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Notifications\TaskAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendTaskReminders extends Command
{
    protected $signature = 'tasks:remind';
    protected $description = 'Send reminders for upcoming/overdue deadlines and pending approvals';

    public function handle(): int
    {
        $day = today()->toDateString();

        Task::with(['assignee', 'creator'])
            ->where('status', '!=', 'completed')
            ->where('due_date', '<=', today()->addDays(2)->toDateString())
            ->each(function (Task $t) use ($day) {
                if (! $t->assignee || ! Cache::add("remind:due:{$t->id}:{$day}", 1, now()->endOfDay())) {
                    return;
                }
                $msg = $t->is_overdue
                    ? 'Task is overdue (due ' . $t->due_date->toDateString() . ')'
                    : 'Task is due on ' . $t->due_date->toDateString();
                rescue(fn () => $t->assignee->notify(new TaskAlert($t, $msg, true)));
            });

        Task::with('creator')->where('status', 'pending_review')->each(function (Task $t) use ($day) {
            if (! $t->creator || ! Cache::add("remind:review:{$t->id}:{$day}", 1, now()->endOfDay())) {
                return;
            }
            rescue(fn () => $t->creator->notify(new TaskAlert($t, 'Work is waiting for your approval', true)));
        });

        $this->info('Reminders sent.');

        return self::SUCCESS;
    }
}
