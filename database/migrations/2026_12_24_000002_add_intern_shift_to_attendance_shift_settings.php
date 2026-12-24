<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendance_shift_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('attendance_shift_settings', 'intern_shift_enabled')) {
                $table->boolean('intern_shift_enabled')->default(true)->after('staff_applied_roles');
            }
            if (!Schema::hasColumn('attendance_shift_settings', 'intern_shift_name')) {
                $table->string('intern_shift_name', 100)->default('Internship Shift')->after('intern_shift_enabled');
            }
            if (!Schema::hasColumn('attendance_shift_settings', 'intern_start_time')) {
                $table->string('intern_start_time', 20)->default('10:00 AM')->after('intern_shift_name');
            }
            if (!Schema::hasColumn('attendance_shift_settings', 'intern_end_time')) {
                $table->string('intern_end_time', 20)->default('04:00 PM')->after('intern_start_time');
            }
            if (!Schema::hasColumn('attendance_shift_settings', 'intern_grace_period_minutes')) {
                $table->unsignedSmallInteger('intern_grace_period_minutes')->default(15)->after('intern_end_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_shift_settings', function (Blueprint $table) {
            $cols = array_filter([
                'intern_shift_enabled',
                'intern_shift_name',
                'intern_start_time',
                'intern_end_time',
                'intern_grace_period_minutes',
            ], fn ($c) => Schema::hasColumn('attendance_shift_settings', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
