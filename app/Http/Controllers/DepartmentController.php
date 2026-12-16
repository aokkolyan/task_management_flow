<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:80|unique:departments,name']);
        Department::create($d);
        AuditLog::record('Added department ' . $d['name']);

        return back()->with('ok', 'Department added.');
    }

    public function destroy(Department $department)
    {
        AuditLog::record('Deleted department ' . $department->name);
        $department->delete();

        return back()->with('ok', 'Department deleted.');
    }
}
