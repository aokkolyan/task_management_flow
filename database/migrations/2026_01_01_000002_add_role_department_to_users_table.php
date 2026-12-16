<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('employee')->after('password')->index();
            $t->foreignId('department_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $t->boolean('is_active')->default(true)->after('department_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('department_id');
            $t->dropIndex(['role']);
            $t->dropColumn(['role', 'is_active']);
        });
    }
};
