<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('timetable_slots', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('level');
            $table->string('day');
            $table->time('start_time');
            $table->time('end_time');
        });

        Schema::table('timetable_slots', function (Blueprint $table) {
            $table->index(['level', 'day']);
        });
    }

    public function down(): void
    {
        Schema::table('timetable_slots', function (Blueprint $table) {
            $table->dropIndex(['level', 'day']);
            $table->dropConstrainedForeignId('course_id');
            $table->dropColumn(['level', 'day', 'start_time', 'end_time']);
        });
    }
};
