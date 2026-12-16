<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'todo' => 'To do',
        'in_progress' => 'In progress',
        'pending_review' => 'Pending review',
        'completed' => 'Completed',
    ];

    public const PRIORITIES = ['high', 'medium', 'low'];

    protected $fillable = [
        'title', 'description', 'category_id', 'department_id', 'assigned_to', 'created_by',
        'priority', 'status', 'progress', 'start_date', 'due_date', 'completed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function department(): BelongsTo { return $this->belongsTo(Department::class); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function comments(): HasMany { return $this->hasMany(TaskComment::class)->latest(); }
    public function attachments(): HasMany { return $this->hasMany(TaskAttachment::class); }
    public function activities(): HasMany { return $this->hasMany(TaskActivity::class)->latest(); }

    protected function isOverdue(): Attribute
    {
        return Attribute::get(fn () => $this->status !== 'completed'
            && $this->due_date !== null
            && $this->due_date->lt(today()));
    }

    public function scopeOverdue(Builder $q): Builder
    {
        return $q->where('status', '!=', 'completed')->where('due_date', '<', today()->toDateString());
    }

    /** Employees only see tasks assigned to them, or unassigned tasks of their department. */
    public function scopeVisibleTo(Builder $q, User $u): Builder
    {
        if ($u->isManager()) {
            return $q;
        }

        return $q->where(function ($w) use ($u) {
            $w->where('assigned_to', $u->id)
              ->orWhere(fn ($x) => $x->whereNull('assigned_to')
                  ->whereNotNull('department_id')
                  ->where('department_id', $u->department_id));
        });
    }

    public function logActivity(string $action, ?string $note = null): void
    {
        $this->activities()->create(['user_id' => auth()->id(), 'action' => $action, 'note' => $note]);
    }
}
