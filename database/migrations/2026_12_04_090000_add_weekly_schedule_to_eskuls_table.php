<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eskuls', function (Blueprint $table) {
            if (!Schema::hasColumn('eskuls', 'day_of_week')) {
                $table->unsignedTinyInteger('day_of_week')->nullable()->after('instruktur_id');
            }
            if (!Schema::hasColumn('eskuls', 'start_time')) {
                $table->time('start_time')->nullable()->after('day_of_week');
            }
            if (!Schema::hasColumn('eskuls', 'end_time')) {
                $table->time('end_time')->nullable()->after('start_time');
            }
            if (!Schema::hasColumn('eskuls', 'location')) {
                $table->string('location', 100)->nullable()->after('end_time');
            }
        });

        // Backfill jadwal rutin mingguan tiap eskul dari jadwal terbaru yang pernah tercatat
        $eskuls = DB::table('eskuls')->get();
        foreach ($eskuls as $eskul) {
            $latestSchedule = DB::table('schedules')
                ->where('eskul_id', $eskul->id)
                ->orderByDesc('activity_date')
                ->first();

            if ($latestSchedule) {
                $dayOfWeek = \Carbon\Carbon::parse($latestSchedule->activity_date)->dayOfWeekIso;
                DB::table('eskuls')
                    ->where('id', $eskul->id)
                    ->update([
                        'day_of_week' => $dayOfWeek,
                        'start_time' => $latestSchedule->start_time,
                        'end_time' => $latestSchedule->end_time,
                        'location' => $latestSchedule->location,
                    ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('eskuls', function (Blueprint $table) {
            $cols = array_filter(['day_of_week', 'start_time', 'end_time', 'location'], fn($c) => Schema::hasColumn('eskuls', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
