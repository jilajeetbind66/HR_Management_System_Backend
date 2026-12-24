<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Restore users.avatar from employees.avatar for all employee-linked accounts
        // in case an HR/Admin user's avatar was overwritten while uploading another employee's photo.
        $employees = DB::table('employees')
            ->whereNull('deleted_at')
            ->whereNotNull('avatar')
            ->get(['id', 'avatar']);

        foreach ($employees as $emp) {
            DB::table('users')
                ->where('employee_id', $emp->id)
                ->update([
                    'avatar' => $emp->avatar,
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op rollback
    }
};
