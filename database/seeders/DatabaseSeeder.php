<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = collect(['Operations', 'Finance', 'IT'])
            ->mapWithKeys(fn ($n) => [$n => Department::firstOrCreate(['name' => $n])->id]);

        foreach (['Maintenance', 'Inspection', 'Finance', 'Reporting', 'Planning'] as $c) {
            Category::firstOrCreate(['name' => $c]);
        }

        // Demo accounts: password is "password". Change or delete them before going live.
        $mk = fn ($n, $e, $r, $d) => User::firstOrCreate(
            ['email' => $e],
            ['name' => $n, 'password' => 'password', 'role' => $r, 'department_id' => $dept[$d]]
        );
        $mk('Sokha Chea', 'admin@example.com', 'admin', 'IT');
        $mgr = $mk('Dara Pich', 'manager@example.com', 'manager', 'Operations');
        $srey = $mk('Srey Neang', 'srey@example.com', 'employee', 'Operations');
        $vibol = $mk('Vibol Keo', 'vibol@example.com', 'employee', 'Finance');
        $malis = $mk('Malis Sok', 'malis@example.com', 'employee', 'IT');

        if (Task::count()) {
            return;
        }

        $rows = [
            ['Inspect canal gate 4', 'Inspection', 'high', 'in_progress', 60, $srey, -6, -1],
            ['Quarterly budget summary', 'Finance', 'medium', 'todo', 0, $vibol, -1, 5],
            ['Update asset register', 'Maintenance', 'medium', 'pending_review', 100, $malis, -8, 1],
            ['Safety training schedule', 'Planning', 'low', 'completed', 100, $srey, -10, -4],
            ['Monthly water level report', 'Reporting', 'high', 'in_progress', 35, $srey, -2, 3],
            ['Replace server backup disk', 'Maintenance', 'high', 'todo', 0, $malis, 0, 2],
            ['Audit procurement files', 'Finance', 'medium', 'in_progress', 20, $vibol, -3, -2],
        ];
        foreach ($rows as [$title, $cat, $pri, $st, $pr, $user, $s, $e]) {
            $t = Task::create([
                'title' => $title,
                'description' => 'Sample task.',
                'category_id' => Category::where('name', $cat)->value('id'),
                'department_id' => $user->department_id,
                'assigned_to' => $user->id,
                'created_by' => $mgr->id,
                'priority' => $pri,
                'status' => $st,
                'progress' => $pr,
                'start_date' => today()->addDays($s),
                'due_date' => today()->addDays($e),
                'completed_at' => $st === 'completed' ? now() : null,
            ]);
            $t->activities()->create(['user_id' => $mgr->id, 'action' => 'Task created']);
        }
    }
}
