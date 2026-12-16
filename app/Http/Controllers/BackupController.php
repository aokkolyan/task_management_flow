<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

/**
 * Simple JSON export of the main tables (passwords excluded).
 * For production use mysqldump or spatie/laravel-backup on a schedule.
 */
class BackupController extends Controller
{
    public function download()
    {
        AuditLog::record('Downloaded data backup');

        $data = ['generated_at' => now()->toIso8601String()];
        foreach (['departments', 'categories', 'tasks', 'task_comments', 'task_activities'] as $table) {
            $data[$table] = DB::table($table)->get();
        }
        $data['users'] = DB::table('users')->get(['id', 'name', 'email', 'role', 'department_id', 'is_active']);

        return response()->streamDownload(
            function () use ($data) {
                echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            },
            'taskflow-backup-' . now()->format('Ymd-His') . '.json',
            ['Content-Type' => 'application/json']
        );
    }
}
