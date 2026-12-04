<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        if (!Schema::hasTable('pegawai')) {
            Schema::create('pegawai', function (Blueprint $table) {
                $table->integer('id')->primary()->autoIncrement();
                $table->string('nip', 50)->nullable()->unique();
                $table->string('nama', 255);
                $table->string('email', 255)->nullable()->unique();
                $table->string('no_hp', 30)->nullable();
                $table->string('jabatan', 100)->nullable();
                $table->integer('role_id')->nullable();
                $table->foreign('role_id')->references('id')->on('roles')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('users', 'pegawai_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('pegawai_id')->nullable()->after('role_id');
                $table->foreign('pegawai_id')->references('id')->on('pegawai')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('kesiswaan_attendances')) {
            Schema::create('kesiswaan_attendances', function (Blueprint $table) {
                $table->integer('id')->primary()->autoIncrement();
                $table->integer('student_id');
                $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
                $table->date('activity_date');
                $table->integer('eskul_id')->nullable();
                $table->foreign('eskul_id')->references('id')->on('eskuls')->nullOnDelete();
                $table->string('scope_key', 30)->default('ALL');
                $table->enum('status', ['HADIR', 'SAKIT', 'IZIN', 'ALPA', 'DISPEN']);
                $table->text('notes')->nullable();
                $table->integer('input_by');
                $table->foreign('input_by')->references('id')->on('users')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['student_id', 'activity_date', 'scope_key'], 'kesiswaan_att_unique');
            });
        }

        if (!Schema::hasColumn('attendances', 'source')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->string('source', 20)->default('INSTRUKTUR')->after('status');
                $table->enum('initial_status', ['HADIR', 'SAKIT', 'IZIN', 'ALPA', 'DISPEN'])->nullable()->after('source');
                $table->boolean('is_overridden')->default(false)->after('initial_status');
            });
        }

        Schema::enableForeignKeyConstraints();

        // Pastikan role Kesiswaan tersedia di tabel roles
        $hasKesiswaan = DB::table('roles')->whereRaw('LOWER(name) = ?', ['kesiswaan'])->exists();
        if (!$hasKesiswaan) {
            DB::table('roles')->insert(['name' => 'Kesiswaan']);
        }

        // Backfill data pegawai untuk user yang sudah ada (menghubungkan roles -> pegawai -> users)
        $rolesById = DB::table('roles')->pluck('name', 'id');
        $users = DB::table('users')->whereNull('pegawai_id')->get();
        $now = now();

        foreach ($users as $user) {
            $existingPegawai = $user->email
                ? DB::table('pegawai')->where('email', $user->email)->first()
                : null;

            if ($existingPegawai) {
                $pegawaiId = $existingPegawai->id;
            } else {
                $pegawaiId = DB::table('pegawai')->insertGetId([
                    'nip' => null,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'no_hp' => null,
                    'jabatan' => $rolesById[$user->role_id] ?? 'Pegawai',
                    'role_id' => $user->role_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('users')->where('id', $user->id)->update(['pegawai_id' => $pegawaiId]);
        }
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        if (Schema::hasColumn('attendances', 'source')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropColumn(['source', 'initial_status', 'is_overridden']);
            });
        }

        Schema::dropIfExists('kesiswaan_attendances');

        if (Schema::hasColumn('users', 'pegawai_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['pegawai_id']);
                $table->dropColumn('pegawai_id');
            });
        }

        Schema::dropIfExists('pegawai');

        Schema::enableForeignKeyConstraints();
    }
};
