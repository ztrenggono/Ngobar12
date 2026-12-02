<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Rapihin relasi murid: rombel/rayon jadi foreign key, NIS & no. telp jadi string.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('murids', function (Blueprint $table) {
            $table->string('nis', 20)->change();
            $table->string('no_telp', 20)->change();
        });

        $this->removeDuplicateRombels();

        Schema::table('rombels', function (Blueprint $table) {
            $table->unique('rombel');
        });

        Schema::table('murids', function (Blueprint $table) {
            $table->foreignId('rombel_id')->nullable()->after('nama')->constrained('rombels')->restrictOnDelete();
            $table->foreignId('rayon_id')->nullable()->after('rombel_id')->constrained('rayons')->restrictOnDelete();
        });

        $this->moveRelationsToForeignKeys();
        $this->normalizePhoneNumbers();

        Schema::table('murids', function (Blueprint $table) {
            $table->foreignId('rombel_id')->nullable(false)->change();
            $table->foreignId('rayon_id')->nullable(false)->change();
        });

        Schema::table('murids', function (Blueprint $table) {
            $table->dropColumn(['rombel', 'rayon']);
        });
    }

    public function down(): void
    {
        Schema::table('murids', function (Blueprint $table) {
            $table->string('rombel')->nullable()->after('nama');
            $table->string('rayon')->nullable()->after('rombel');
        });

        DB::table('murids')->get(['id', 'rombel_id', 'rayon_id'])->each(function ($murid) {
            DB::table('murids')->where('id', $murid->id)->update([
                'rombel' => DB::table('rombels')->where('id', $murid->rombel_id)->value('rombel'),
                'rayon' => DB::table('rayons')->where('id', $murid->rayon_id)->value('rayon'),
            ]);
        });

        Schema::table('murids', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rombel_id');
            $table->dropConstrainedForeignId('rayon_id');
            $table->string('rombel')->nullable(false)->change();
            $table->string('rayon')->nullable(false)->change();
            $table->integer('nis')->change();
            $table->string('no_telp', 255)->change();
        });

        Schema::table('rombels', function (Blueprint $table) {
            $table->dropUnique(['rombel']);
        });
    }

    private function removeDuplicateRombels(): void
    {
        $duplicates = DB::table('rombels')
            ->select('rombel')
            ->groupBy('rombel')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('rombel');

        foreach ($duplicates as $rombel) {
            $keepId = DB::table('rombels')->where('rombel', $rombel)->min('id');

            DB::table('rombels')
                ->where('rombel', $rombel)
                ->where('id', '!=', $keepId)
                ->delete();
        }
    }

    private function moveRelationsToForeignKeys(): void
    {
        $now = now();

        DB::table('murids')->get(['id', 'rombel', 'rayon'])->each(function ($murid) use ($now) {
            $rombelId = DB::table('rombels')->where('rombel', $murid->rombel)->value('id');

            if ($rombelId === null) {
                $rombelId = DB::table('rombels')->insertGetId([
                    'rombel' => $murid->rombel,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $rayonId = DB::table('rayons')->where('rayon', $murid->rayon)->value('id');

            if ($rayonId === null) {
                $rayonId = DB::table('rayons')->insertGetId([
                    'rayon' => $murid->rayon,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('murids')->where('id', $murid->id)->update([
                'rombel_id' => $rombelId,
                'rayon_id' => $rayonId,
            ]);
        });
    }

    private function normalizePhoneNumbers(): void
    {
        DB::table('murids')->get(['id', 'no_telp'])->each(function ($murid) {
            $digits = preg_replace('/\D+/', '', (string) $murid->no_telp);

            if ($digits === '') {
                return;
            }

            if (str_starts_with($digits, '62')) {
                $digits = substr($digits, 2);
            } elseif (str_starts_with($digits, '0')) {
                $digits = substr($digits, 1);
            }

            if (! preg_match('/^8[0-9]{7,11}$/', $digits)) {
                return;
            }

            DB::table('murids')->where('id', $murid->id)->update([
                'no_telp' => '+62'.$digits,
            ]);
        });
    }
};
