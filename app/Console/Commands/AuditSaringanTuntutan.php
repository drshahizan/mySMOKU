<?php

namespace App\Console\Commands;

use App\Exports\AuditSaringanTuntutanExport;
use App\Models\Tuntutan;
use App\Services\PermohonanSemula;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AuditSaringanTuntutan extends Command
{
    protected $signature = 'tuntutan:audit-saringan {--institusi=IPTS : IPTS, UA, POLI atau KK} {--excel : Simpan laporan XLSX dalam storage/app/audit}';
    protected $description = 'Semak tuntutan BKOKU tanpa mengubah data. Padankan dapatan dengan lejer sebelum membuat keputusan.';

    private const TYPES = ['IPTS' => 'IPTS', 'UA' => 'UA', 'POLI' => 'P', 'KK' => 'KK'];
    private const LIMIT = 6200;
    private const LABELS = [
        'limit' => 'Disokong terdahulu ≥ RM6,200',
        'over' => 'Termasuk tuntutan semasa > RM6,200',
        'ref' => 'Rujukan semasa berulang',
        'same' => 'Tahun dan sesi sama dengan Layak atau Dibayar',
        'repeat' => 'Tahun dan sesi semasa berulang',
        'future' => 'Terlalu awal untuk tuntutan pada tarikh audit',
        'invalid' => 'Tahun atau sesi tidak sah',
        'resubmit' => 'ID semasa dihantar selepas Tidak Layak',
        'history' => 'Ada tahun dan sesi berulang dalam sejarah',
        'pastRef' => 'Ada rujukan berulang dalam sejarah',
        'pastReject' => 'Ada ID dihantar selepas Tidak Layak dalam sejarah',
    ];

    public function handle(): int
    {
        $type = strtoupper(trim($this->option('institusi')));
        if (!isset(self::TYPES[$type])) {
            $this->error('Pilih IPTS, UA, POLI atau KK.');
            return self::FAILURE;
        }

        $date = today();
        $report = DB::transaction(fn () => $this->audit(self::TYPES[$type], $date));
        $this->info("BKOKU $type | ".$date->toDateString().' | Semakan sahaja');
        $this->table(['Dapatan', 'Baharu', 'Saringan', 'Disokong', 'Dikembalikan', 'Jumlah'], $report['summary']);
        $this->warn('Kategori bertindih. Amaun disokong tidak mengesahkan pembayaran. Semak lejer termasuk permohonan asal.');
        if ($this->option('excel')) {
            $path = (new AuditSaringanTuntutanExport())->save($type, $report);
            $this->info("Laporan disimpan di $path");
        }

        return self::SUCCESS;
    }

    private function audit(string $type, $date): array
    {
        // Same scope as the secretariat table. The tab counter only includes status 2.
        $academic = fn ($q) => $q->where('status', 1)->whereHas('peringkat')
            ->whereHas('infoipt', fn ($ipt) => $ipt->where('jenis_institusi', $type));
        $active = Tuntutan::whereHas('akademik', $academic)
            ->whereHas('permohonan', fn ($q) => $q->where('program', 'BKOKU'))
            ->whereIn('status', [2, 3, 4, 5])
            ->with(['smoku:id,nama', 'akademik' => fn ($q) => $academic($q)->with('infoipt')])
            ->orderByDesc('tarikh_hantar')->orderByDesc('id')->get()->keyBy('id');
        $students = $active->keyBy('smoku_id');
        $all = DB::table('tuntutan')->whereIn('smoku_id', $students->keys())
            ->orderBy('smoku_id')->orderBy('id')->get();
        $groups = $all->groupBy(fn ($row) => $row->smoku_id.'-'.$row->permohonan_id);
        $events = DB::table('sejarah_tuntutan')->whereIn('tuntutan_id', $all->pluck('id'))
            ->orderBy('created_at')->orderBy('id')->get(['tuntutan_id', 'status', 'created_at'])->groupBy('tuntutan_id');
        $notes = DB::table('tuntutan_saringan')->whereIn('tuntutan_id', $all->pluck('id'))
            ->orderBy('id')->get(['tuntutan_id', 'status', 'catatan'])->groupBy('tuntutan_id');
        $labels = DB::table('bk_status')->pluck('status', 'kod_status');
        $labels[2] = 'Baharu';
        $reused = $events->map(function ($list) {
            $rejected = false;
            foreach ($list as $event) {
                if ($rejected && (int) $event->status === 2) {
                    return true;
                }
                $rejected = $rejected || (int) $event->status === 7;
            }
            return false;
        });

        $rows = [];
        $history = [];
        foreach ($groups as $claims) {
            $refs = $claims->filter(fn ($r) => filled($r->no_rujukan_tuntutan))->countBy('no_rujukan_tuntutan');
            $terms = $claims->filter(fn ($r) => $r->sesi && $r->semester)
                ->countBy(fn ($r) => $r->sesi.'-'.(int) $r->semester);
            $hasReuse = $claims->contains(fn ($r) => $reused->get($r->id, false));
            foreach ($claims as $r) {
                $student = $students[$r->smoku_id];
                $current = $active->has($r->id);
                $base = [
                    'SMOKU ID' => $r->smoku_id, 'ID Tuntutan' => $r->id,
                    'Nama' => $student->smoku?->nama, 'Sejarah' => route('sejarah.tuntutan', $r->smoku_id),
                    'Status' => $labels[$r->status] ?? $r->status, 'Tahun' => $r->sesi,
                    'Sesi' => $r->semester, 'Tarikh hantar' => $r->tarikh_hantar,
                    'Rujukan' => $r->no_rujukan_tuntutan, 'ID Permohonan' => $r->permohonan_id,
                ];
                $trail = $events->get($r->id, collect())->map(fn ($e) => $e->created_at.' • '.($labels[$e->status] ?? $e->status))->implode("\n");
                $history[] = $base + [
                    'Dalam senarai' => $current ? 'Ya' : 'Tidak',
                    'Dituntut (RM)' => $r->jumlah, 'Yuran disokong (RM)' => $r->yuran_disokong,
                    'Wang saku disokong (RM)' => $r->wang_saku_disokong,
                    'Yuran dibayar DB (RM)' => $r->yuran_dibayar, 'Wang saku dibayar DB (RM)' => $r->wang_saku_dibayar,
                    'No. baucer' => $r->no_baucer, 'Tarikh baucer' => $r->tarikh_baucer,
                    'Sejarah status' => $trail,
                    'Catatan saringan' => $notes->get($r->id, collect())->map(fn ($s) => ($labels[$s->status] ?? $s->status).' • '.$s->catatan)->implode("\n"),
                ];
                if (!$current) {
                    continue;
                }

                $approved = $claims->filter(fn ($p) => $p->id !== $r->id && $r->sesi && $p->sesi === $r->sesi
                    && in_array((int) $p->status, [6, 8], true));
                $total = round($approved->sum(fn ($p) => $p->wang_saku_disokong + $p->yuran_disokong), 2);
                $year = (int) $r->sesi;
                $term = (int) $r->semester;
                $valid = $year >= 1000 && $r->sesi === $year.'/'.($year + 1) && in_array($term, [1, 2], true);
                $flags = array_keys(array_filter([
                    'limit' => $total >= self::LIMIT,
                    'over' => round($total + $r->jumlah, 2) > self::LIMIT,
                    'ref' => $refs->get($r->no_rujukan_tuntutan, 0) > 1,
                    'same' => $term && $approved->contains(fn ($p) => (int) $p->semester === $term),
                    'repeat' => $terms->get($r->sesi.'-'.$term, 0) > 1,
                    'future' => $valid && PermohonanSemula::mulaTuntutanBkoku($year, $term)->gt($date),
                    'invalid' => !$valid,
                    'resubmit' => $reused->get($r->id, false),
                    'history' => $terms->max() > 1,
                    'pastRef' => $refs->max() > 1,
                    'pastReject' => $hasReuse,
                ]));
                $priority = match (true) {
                    in_array('over', $flags) || in_array('limit', $flags) => '1 • Semak lejer',
                    in_array('same', $flags) => '2 • Semak sesi dibayar',
                    (bool) array_intersect($flags, ['ref', 'resubmit']) => '3 • Semak sejarah ID',
                    (bool) $flags => '4 • Semak sesi dan sejarah',
                    default => '5 • Semakan biasa',
                };
                $rows[] = [
                    'status' => (int) $r->status, 'flags' => $flags,
                    'values' => $base + [
                        'Keutamaan' => $priority,
                        'Dapatan' => implode("\n", array_map(fn ($key) => self::LABELS[$key], $flags)),
                        'Dituntut (RM)' => $r->jumlah, 'Disokong terdahulu (RM)' => $total,
                        'ID Layak atau Dibayar tahun sama' => $approved->pluck('id')->implode(', '),
                        'Institusi semasa' => $student->akademik?->infoipt?->nama_institusi,
                        'Tahun dan sesi sebenar' => null, 'Amaun sebenar dibayar (RM)' => null,
                        'Tindakan pembetulan' => null,
                    ],
                ];
            }
        }
        $rows = collect($rows)->sortBy(fn ($row) => $row['values']['Keutamaan'])->values();
        $summary = [];
        foreach (['all' => 'Jumlah tuntutan', 'check' => 'Ada sekurang-kurangnya satu tanda'] + self::LABELS as $key => $label) {
            $subset = $rows->filter(fn ($row) => $key === 'all' || ($key === 'check' ? (bool) $row['flags'] : in_array($key, $row['flags'], true)));
            $counts = $subset->countBy('status');
            $summary[] = [$label, $counts[2] ?? 0, $counts[3] ?? 0, $counts[4] ?? 0, $counts[5] ?? 0, $subset->count()];
        }
        return compact('summary', 'rows', 'history');
    }
}
