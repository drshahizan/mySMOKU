<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class BaikiSaringanTuntutan extends Command
{
    protected $signature = 'tuntutan:baiki-saringan
        {--id= : Satu ID tuntutan dalam audit IPTS Disember 2026}
        {--bukti= : Rujukan pengesahan lejer atau semakan sekretariat}
        {--sesi-baharu= : Untuk pengasingan sahaja, 2026/2027-1 atau 2026/2027-2 yang disahkan}
        {--rollback= : UUID sandaran untuk dipulihkan}
        {--apply : Simpan selepas semakan, termasuk untuk rollback}';

    protected $description = 'Simulasi pembetulan IPTS Disember 2026. Satu kes bagi setiap transaksi.';

    // ID => [SMOKU, permohonan, tahun asal, sesi asal, status, tahun sasaran, sesi sasaran].
    // Cadangan daripada kronologi sahaja. Pegawai mesti mengesahkan padanan baucer.
    private const TERMS = [
        20882 => [2661, 2661, 2026, 2, 8, 2025, 2],
        23024 => [2661, 2661, 2026, 2, 8, 2026, 1],
        21700 => [4187, 4184, 2026, 2, 6, 2025, 2],
        23374 => [4187, 4184, 2026, 2, 6, 2026, 1],
        23006 => [4279, 6305, 2025, 2, 6, 2026, 1],
        21287 => [4360, 4230, 2025, 1, 6, 2025, 2],
        21561 => [4683, 4231, 2025, 1, 6, 2025, 2],
        21353 => [4736, 5779, 2026, 1, 6, 2025, 2],
        22955 => [4736, 5779, 2026, 2, 6, 2026, 1],
        23028 => [5048, 4274, 2025, 1, 8, 2026, 1],
        21375 => [7410, 6340, 2026, 2, 6, 2025, 2],
        23094 => [7410, 6340, 2026, 2, 6, 2026, 1],
        20750 => [7573, 5771, 2026, 2, 6, 2025, 2],
        21659 => [8831, 6355, 2026, 2, 6, 2025, 2],
        21731 => [8954, 6238, 2025, 1, 6, 2026, 1],
        21501 => [9155, 6646, 2026, 1, 6, 2025, 2],
    ];

    // SMOKU, permohonan, tahun, sesi, status semasa, audit, sejarah Disember.
    private const SPLITS = [
        23516 => [4360, 4230, 2025, 1, 2, 9598, 44056],
        23402 => [6436, 4803, 2025, 2, 2, 9023, 43937],
        23368 => [7487, 5713, 2025, 1, 2, 9569, 44048],
    ];

    public function handle(): int
    {
        $apply = $this->option('apply');
        $rollback = $this->option('rollback');
        $input = $this->option('id');
        $plans = self::TERMS + self::SPLITS;
        if (!$apply) {
            $this->info('Simulasi sahaja. Tiada data diubah.');
        }
        try {
            if ($rollback !== null) {
                if ($input !== null || $this->option('sesi-baharu') !== null || !Str::isUuid($rollback)) {
                    throw new RuntimeException('Gunakan UUID sandaran sahaja untuk rollback.');
                }
                $this->restore($rollback, $apply);
                return self::SUCCESS;
            }
            if ($input === null) {
                $this->warn('4363 / 21619 ditahan untuk semakan dua baucer September. Jangan asingkan secara automatik.');
            }
            if (($input !== null && !isset($plans[$input])) || ($apply && ($input === null || blank($this->option('bukti'))))) {
                throw new RuntimeException('Pilih satu --id yang tersenarai. Untuk --apply sertakan --bukti pengesahan.');
            }
            if ($this->option('sesi-baharu') !== null && !isset(self::SPLITS[$input])) {
                throw new RuntimeException('Sesi baharu hanya untuk satu kes pengasingan.');
            }
            $failed = false;
            foreach ($plans as $id => $plan) {
                if ($input !== null && (int) $input !== $id) {
                    continue;
                }
                try {
                    $uuid = DB::transaction(fn () => $this->process($id, $plan, $apply));
                    if ($uuid) {
                        $this->info("Disimpan. UUID sandaran $uuid");
                    }
                } catch (RuntimeException $e) {
                    $failed = true;
                    $this->warn("#$id ditahan. ".$e->getMessage());
                }
            }
            return $failed && $input !== null ? self::FAILURE : self::SUCCESS;
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }
    }

    private function snapshot(int $student, int $application, bool $lock): array
    {
        $read = fn ($q) => ($lock ? $q->lockForUpdate() : $q)->orderBy('id')->get()->keyBy('id')
            ->map(fn ($row) => (array) $row)->all();
        $claims = $read(DB::table('tuntutan')->where('smoku_id', $student)->where('permohonan_id', $application));
        $state = ['tuntutan' => $claims];
        foreach (['sejarah_tuntutan', 'tuntutan_saringan', 'tuntutan_item'] as $table) {
            $state[$table] = $read(DB::table($table)->whereIn('tuntutan_id', array_keys($claims)));
        }
        return $state;
    }

    private function process(int $id, array $plan, bool $apply): ?string
    {
        [$student, $application, $year, $term, $status] = $plan;
        $before = $this->snapshot($student, $application, $apply);
        $row = $before['tuntutan'][$id] ?? null;
        $yearLabel = $year.'/'.($year + 1);
        if (!$row || $row['sesi'] !== $yearLabel || (int) $row['semester'] !== $term
            || (int) $row['status'] !== $status || $row['data_migrate'] !== null
            || (float) $row['amaun_wang_saku'] !== 3100.0 || (float) $row['jumlah'] !== 3100.0) {
            throw new RuntimeException('Data asal berubah atau sudah diproses.');
        }

        $newId = null;
        $event = null;
        $this->line("SMOKU $student | #$id | $yearLabel-$term");
        if (isset(self::SPLITS[$id])) {
            $event = $plan[6];
            $newId = $this->split($row, $before, $plan[5], $event, $apply);
        } else {
            $target = $plan[5].'/'.($plan[5] + 1);
            $this->line("  Cadangan $target-{$plan[6]} selepas pengesahan baucer.");
            if ((float) $row['wang_saku_disokong'] !== 3100.0 || (float) $row['yuran_disokong'] !== 0.0) {
                throw new RuntimeException('Amaun disokong berubah.');
            }
            foreach ($before['tuntutan'] as $other) {
                if ($other['sesi'] === $target && (int) $other['semester'] === $plan[6]) {
                    if (in_array((int) $other['status'], [6, 8], true)) {
                        throw new RuntimeException("Sasaran bertindih dengan #{$other['id']}. Semak rekod itu dahulu.");
                    }
                    $this->warn("  Sesi sama dengan #{$other['id']} berstatus {$other['status']}. Semak sebelum saringan.");
                }
            }
            if ($apply) {
                $this->update('tuntutan', $id, ['sesi' => $target, 'semester' => $plan[6], 'updated_at' => now()]);
            }
        }
        if (!$apply) {
            return null;
        }

        // Save before committing. Any failure to persist the encrypted copy aborts the transaction.
        $after = $this->snapshot($student, $application, true);
        $uuid = (string) Str::uuid();
        $backup = compact('student', 'application', 'id', 'newId', 'event', 'before', 'after') + [
            'database' => DB::connection()->getDatabaseName(), 'evidence' => $this->option('bukti'),
            'created' => now()->toIso8601String(),
        ];
        $file = $this->path($uuid);
        File::ensureDirectoryExists(dirname($file), 0700);
        $encrypted = Crypt::encryptString(json_encode($backup, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION));
        if (File::put($file, $encrypted, true) !== strlen($encrypted) || File::get($file) !== $encrypted) {
            throw new RuntimeException('Sandaran gagal.');
        }
        return $uuid;
    }

    private function split(array $row, array $state, int $auditId, int $event, bool $apply): ?int
    {
        $id = $row['id'];
        $children = fn ($table) => collect($state[$table])->where('tuntutan_id', $id);
        $history = $children('sejarah_tuntutan');
        $review = $children('tuntutan_saringan');
        $audit = DB::table('audit_logs')->where('id', $auditId)->where('auditable_id', $id)
            ->where('auditable_type', \App\Models\Tuntutan::class)->where('event', 'updated')->first();
        $old = json_decode($audit->old_values ?? '{}', true);
        $new = json_decode($audit->new_values ?? '{}', true);
        if (!$audit || ($old['status'] ?? null) != 7 || ($new['status'] ?? null) != 2
            || ($old['tarikh_hantar'] ?? null) !== substr($row['created_at'], 0, 10)
            || ($new['tarikh_hantar'] ?? null) !== $row['tarikh_hantar']
            || isset($old['sesi']) || isset($old['semester'])
            || $history->pluck('status')->all() != [2, 3, 7, 2] || $history->last()['id'] != $event
            || $history->last()['created_at'] !== $audit->created_at
            || $review->pluck('status')->all() != [7] || $children('tuntutan_item')->isNotEmpty()
            || !str_ends_with($row['no_rujukan_tuntutan'], '/3') || $row['wang_saku'] != 1
            || (float) $row['wang_saku_disokong'] !== 0.0 || $row['yuran']) {
            throw new RuntimeException('Sejarah, audit atau item tidak sepadan.');
        }
        foreach (['no_baucer', 'tarikh_baucer', 'tarikh_transaksi', 'no_cek', 'sesi_bayaran',
            'esp_sent_at', 'esp_sent_response', 'esp_sent_status', 'wang_saku_dibayar', 'yuran_dibayar'] as $field) {
            if ($row[$field] !== null) {
                throw new RuntimeException('Semak maklumat bayaran atau ESP.');
            }
        }
        $ref = substr($row['no_rujukan_tuntutan'], 0, -1).'4';
        if (max(array_keys($state['tuntutan'])) !== $id || DB::table('tuntutan')->where('no_rujukan_tuntutan', $ref)->exists()) {
            throw new RuntimeException('Terdapat tuntutan susulan atau rujukan /4.');
        }
        $target = $this->option('sesi-baharu');
        $this->line("  Pulihkan /3 Tidak Layak pada {$old['tarikh_hantar']}. Pindah sejarah #$event ke /4 Baharu pada {$new['tarikh_hantar']}.");
        if (!$target && !$apply) {
            $this->warn('  Perlu sahkan --sesi-baharu sebelum pengasingan.');
            return null;
        }
        if (!in_array($target, ['2026/2027-1', '2026/2027-2'], true)) {
            throw new RuntimeException('Nyatakan --sesi-baharu yang disahkan.');
        }
        [$year, $term] = explode('-', $target);
        foreach ($state['tuntutan'] as $other) {
            if ($other['sesi'] === $year && $other['semester'] == $term) {
                throw new RuntimeException('Sesi sasaran sudah wujud.');
            }
        }
        $this->line("  Sasaran /4 $target");
        if (!$apply) {
            return null;
        }

        $this->update('tuntutan', $id, ['status' => 7, 'tarikh_hantar' => $old['tarikh_hantar'], 'updated_at' => now()]);
        $newId = DB::table('tuntutan')->insertGetId([
            'smoku_id' => $row['smoku_id'], 'permohonan_id' => $row['permohonan_id'],
            'no_rujukan_tuntutan' => $ref, 'sesi' => $year, 'semester' => $term,
            'status' => 2, 'wang_saku' => 1, 'amaun_wang_saku' => $row['amaun_wang_saku'],
            'jumlah' => $row['jumlah'], 'tarikh_hantar' => $new['tarikh_hantar'],
            'created_at' => $audit->created_at, 'updated_at' => now(),
        ]);
        $this->update('sejarah_tuntutan', $event, ['tuntutan_id' => $newId]);
        return $newId;
    }

    private function update(string $table, int $id, array $values): void
    {
        if (DB::table($table)->where('id', $id)->update($values) !== 1) {
            throw new RuntimeException("Gagal kemas kini $table #$id.");
        }
    }

    private function path(string $uuid): string
    {
        return storage_path("app/audit/sandaran/$uuid.enc");
    }

    private function restore(string $uuid, bool $apply): void
    {
        if (!File::isFile($this->path($uuid))) {
            throw new RuntimeException('Sandaran tidak ditemui.');
        }
        $backup = json_decode(Crypt::decryptString(File::get($this->path($uuid))), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($backup, $apply) {
            $snapshot = fn () => $this->snapshot($backup['student'], $backup['application'], $apply);
            if ($backup['database'] !== DB::connection()->getDatabaseName() || $snapshot() !== $backup['after']) {
                throw new RuntimeException('Data sudah berubah. Semak transaksi berikutnya sebelum rollback.');
            }
            $id = $backup['id'];
            $original = $backup['before']['tuntutan'][$id];
            $this->line("Pulihkan #$id kepada {$original['sesi']}-{$original['semester']} status {$original['status']}.");
            if ($backup['newId']) {
                $this->line("Pindahkan semula sejarah #{$backup['event']} dan padam rekod ciptaan #{$backup['newId']}.");
            }
            if (!$apply) {
                return;
            }
            if ($backup['newId']) {
                $this->update('sejarah_tuntutan', $backup['event'], ['tuntutan_id' => $id]);
                if (DB::table('tuntutan')->where('id', $backup['newId'])->delete() !== 1) {
                    throw new RuntimeException('Rekod ciptaan tidak ditemui.');
                }
            }
            $this->update('tuntutan', $id, array_intersect_key($original, array_flip([
                'status', 'tarikh_hantar', 'sesi', 'semester', 'updated_at',
            ])));
            if ($snapshot() !== $backup['before']) {
                throw new RuntimeException('Hasil tidak sepadan dengan sandaran.');
            }
        });
        if ($apply) {
            $this->info('Rollback berjaya.');
        }
    }
}
