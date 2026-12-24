<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BaikiDuplikasiTuntutan extends Command
{
    protected $signature = 'tuntutan:baiki-duplikasi
        {--smoku-id= : Hadkan semakan kepada seorang pelajar}
        {--asal= : ID tuntutan Dikembalikan}
        {--pendua= : ID tuntutan Dihantar yang berkongsi rujukan}
        {--tindakan= : asing untuk rujukan baharu atau gabung untuk penghantaran semula}
        {--apply : Laksanakan satu pembetulan yang telah disahkan}';

    protected $description = 'Semak rujukan tuntutan berulang. Tiada perubahan tanpa --apply dan pilihan pasangan.';

    public function handle(): int
    {
        foreach (['smoku-id', 'asal', 'pendua'] as $key) {
            $value = $this->option($key);
            if ($value !== null && (!ctype_digit($value) || (int) $value < 1)) {
                $this->error("Nilai --$key mesti ID positif.");
                return self::FAILURE;
            }
        }

        $student = $this->option('smoku-id');
        $action = $this->option('tindakan');
        if (!$this->option('apply')) {
            $this->info('Mod semakan sahaja. Tiada data diubah.');
        }

        if (!$action && !$this->option('apply') && !$this->option('asal') && !$this->option('pendua')) {
            $this->report($student);
            return self::SUCCESS;
        }

        $original = (int) $this->option('asal');
        $duplicate = (int) $this->option('pendua');
        if (!$student || !$original || $duplicate <= $original || !in_array($action, ['asing', 'gabung'], true)) {
            $this->error('Nyatakan --smoku-id, --asal, --pendua dan --tindakan=asing atau --tindakan=gabung. Tiada perubahan.');
            return self::FAILURE;
        }

        try {
            // Jangan kunci rekod ketika menunggu jawapan operator.
            if ($action === 'gabung' && $this->option('apply')) {
                $this->repair((int) $student, $original, $duplicate, $action, false);
                if (!$this->confirm('Sahkan ini penghantaran semula dan rekod pendua boleh dipadam?', false)) {
                    $this->warn('Dibatalkan. Tiada perubahan.');
                    return self::FAILURE;
                }
            }
            DB::transaction(fn () => $this->repair((int) $student, $original, $duplicate, $action, $this->option('apply')));
            if ($this->option('apply')) {
                $this->info('Pembetulan berjaya disimpan.');
            }
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function report(?string $student): void
    {
        $groups = DB::table('tuntutan')
            ->when($student, fn ($q) => $q->where('smoku_id', $student))
            ->where('no_rujukan_tuntutan', '<>', '')
            ->groupBy('smoku_id', 'permohonan_id', 'no_rujukan_tuntutan')
            ->havingRaw('COUNT(*) > 1')
            ->select('smoku_id', 'permohonan_id', 'no_rujukan_tuntutan');

        $rows = DB::table('tuntutan as t')->joinSub($groups, 'g', function ($join) {
            $join->on('g.smoku_id', '=', 't.smoku_id')
                ->on('g.permohonan_id', '=', 't.permohonan_id')
                ->on('g.no_rujukan_tuntutan', '=', 't.no_rujukan_tuntutan');
        })->orderBy('t.id')->get(['t.id', 't.smoku_id', 't.permohonan_id', 't.no_rujukan_tuntutan', 't.sesi', 't.semester', 't.status']);

        $table = [];
        $pairs = 0;
        foreach ($rows->groupBy(fn ($r) => "$r->smoku_id:$r->permohonan_id:$r->no_rujukan_tuntutan") as $group) {
            $first = $group->first();
            $candidate = $group->count() === 2 && (int) $first->status === 5 && (int) $group->last()->status === 2;
            $pairs += (int) $candidate;
            $table[] = [$first->smoku_id, $first->permohonan_id,
                $group->map(fn ($r) => "#$r->id $r->sesi-$r->semester ($r->status)")->implode(' | '),
                $candidate ? 'Sahkan tujuan' : 'Semakan manual'];
        }
        $this->table(['SMOKU', 'Permohonan', 'ID / tahun-sesi (status)', 'Tindakan'], $table);
        $this->info(count($table)." kumpulan, $pairs pasangan 5 dan 2.");
        if ($student) {
            $conflicts = DB::table('tuntutan')->where('smoku_id', $student)
                ->get(['id', 'permohonan_id', 'sesi', 'semester'])
                ->groupBy(fn ($r) => $r->permohonan_id.':'.$r->sesi.':'.(int) $r->semester);
            foreach ($conflicts as $group) {
                if ($group->count() > 1) {
                    $this->warn('Tahun dan sesi bertindih bagi ID '.$group->pluck('id')->implode(', '));
                }
            }
        }
    }

    private function repair(int $student, int $original, int $duplicate, string $action, bool $apply): void
    {
        $lock = fn ($q) => $apply ? $q->lockForUpdate() : $q;
        $applicationId = DB::table('tuntutan')->where('smoku_id', $student)->where('id', $original)->value('permohonan_id');
        $app = $lock(DB::table('permohonan')->where('id', $applicationId)->where('smoku_id', $student))->first();
        if (!$app || !$app->no_rujukan_permohonan) {
            throw new RuntimeException('Permohonan asal tidak ditemui.');
        }
        $rows = $lock(DB::table('tuntutan')->where('permohonan_id', $app->id))->get()->keyBy('id');
        $old = $rows->get($original);
        $new = $rows->get($duplicate);
        if (!$old || !$new || (int) $old->smoku_id !== $student || (int) $new->smoku_id !== $student
            || (int) $old->status !== 5 || (int) $new->status !== 2
            || !$old->no_rujukan_tuntutan || $old->no_rujukan_tuntutan !== $new->no_rujukan_tuntutan
            || $rows->where('no_rujukan_tuntutan', $old->no_rujukan_tuntutan)->count() !== 2) {
            throw new RuntimeException('Pasangan tidak sepadan atau sudah diproses.');
        }
        $this->line("Asal #$original $old->sesi-$old->semester (5), pendua #$duplicate $new->sesi-$new->semester (2).");
        foreach ([$old, $new] as $row) {
            foreach (['data_migrate', 'esp_sent_at', 'esp_sent_status', 'esp_sent_response', 'tarikh_transaksi',
                'no_baucer', 'no_cek', 'tarikh_baucer', 'sesi_bayaran', 'yuran_dibayar', 'wang_saku_dibayar'] as $field) {
                if ($row->$field !== null) {
                    throw new RuntimeException('Rekod migrasi, ESP atau bayaran perlu disemak secara manual.');
                }
            }
        }

        $history = $lock(DB::table('sejarah_tuntutan')->where('tuntutan_id', $duplicate))->get();
        $items = $lock(DB::table('tuntutan_item')->where('tuntutan_id', $duplicate))->get(['id']);
        $screenings = $lock(DB::table('tuntutan_saringan')->where('tuntutan_id', $duplicate))->get(['id']);
        if ($items->isNotEmpty() || $screenings->isNotEmpty() || $history->count() !== 1
            || (int) $history->first()->status !== 2 || (int) $history->first()->smoku_id !== $student) {
            throw new RuntimeException('Item, saringan atau sejarah pendua perlu disemak secara manual.');
        }

        $target = $rows->filter(fn ($r) => $r->sesi === $new->sesi && (int) $r->semester === (int) $new->semester);
        if (!$new->sesi || !$new->semester || $target->except($action === 'gabung' ? [$original, $duplicate] : [$duplicate])->isNotEmpty()) {
            throw new RuntimeException('Sesi sasaran tidak sah atau telah digunakan oleh tuntutan lain.');
        }

        if ($action === 'asing') {
            $next = 1 + $rows->max(fn ($r) => (int) substr(strrchr((string) $r->no_rujukan_tuntutan, '/') ?: '', 1));
            $ref = $app->no_rujukan_permohonan.'/'.$next;
            if (DB::table('tuntutan')->where('no_rujukan_tuntutan', $ref)->exists()) {
                throw new RuntimeException('Rujukan baharu bertindih. Semak secara manual.');
            }
            $this->line("Asingkan #$duplicate kepada rujukan berakhir /$next. Kedua-dua rekod dikekalkan.");
            if ($apply) {
                DB::table('tuntutan')->where('id', $duplicate)->update(['no_rujukan_tuntutan' => $ref, 'updated_at' => now()]);
            }
            return;
        }

        $last = $lock(DB::table('sejarah_tuntutan')->where('tuntutan_id', $original)->latest('id'))->first();
        if (!$last || (int) $last->status !== 5 || $last->created_at > $history->first()->created_at) {
            throw new RuntimeException('Turutan sejarah tidak sepadan.');
        }
        // Hanya gabungkan penghantaran yang sama tanpa kehilangan data tambahan.
        $metadata = ['id', 'sesi', 'semester', 'status', 'tarikh_hantar', 'created_at', 'updated_at'];
        foreach ($new as $key => $value) {
            if (!in_array($key, $metadata, true) && $value !== null && $old->$key !== $value) {
                throw new RuntimeException("Maklumat $key berbeza. Semak secara manual.");
            }
        }
        $this->warn("Gabung ke #$original dengan $new->sesi-$new->semester, status 2 dan tarikh hantar asal. Pindah sejarah dan padam #$duplicate.");
        if (!$apply) {
            return;
        }
        DB::table('tuntutan')->where('id', $original)->update([
            'sesi' => $new->sesi, 'semester' => $new->semester, 'status' => 2, 'updated_at' => now(),
        ]);
        DB::table('sejarah_tuntutan')->where('id', $history->first()->id)->update(['tuntutan_id' => $original]);
        DB::table('tuntutan')->where('id', $duplicate)->delete();
    }
}
