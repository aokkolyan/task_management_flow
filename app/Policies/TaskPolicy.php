<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $u): bool { return true; }

    public function view(User $u, Task $t): bool
    {
        return $u->isManager()
            || $t->assigned_to === $u->id
            || ($t->assigned_to === null && $t->department_id !== null && $t->department_id === $u->department_id);
    }

    public function create(User $u): bool { return $u->isManager(); }
    public function update(User $u, Task $t): bool { return $u->isManager(); }
    public function delete(User $u, Task $t): bool { return $u->isManager(); }

    /** Update progress, comment and attach files. */
    public function progress(User $u, Task $t): bool { return $this->view($u, $t); }
}
