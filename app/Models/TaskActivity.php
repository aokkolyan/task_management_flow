<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskActivity extends Model
{
    protected $fillable = ['task_id', 'user_id', 'action', 'note'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
