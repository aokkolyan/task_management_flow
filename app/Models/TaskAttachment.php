<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskAttachment extends Model
{
    protected $fillable = ['task_id', 'user_id', 'original_name', 'path', 'size'];

    public function task(): BelongsTo { return $this->belongsTo(Task::class)->withTrashed(); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
