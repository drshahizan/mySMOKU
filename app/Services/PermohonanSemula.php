<?php

namespace App\Services;

use App\Models\Akademik;
use App\Models\Permohonan;
use App\Models\SejarahPermohonan;
use App\Models\SejarahTuntutan;
use App\Models\Smoku;
use App\Models\Tuntutan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PermohonanSemula
{
    public static function semakIklan(string $jenis): void
    {
        $iklan = DB::table('bk_tarikh_iklan')->latest('created_at')->first();
        if (!$iklan || !$iklan->$jenis || !now()->between(
            Carbon::parse($iklan->tarikh_mula.' '.$iklan->masa_mula),
            Carbon::parse($iklan->tarikh_tamat.' '.$iklan->masa_tamat)
        )) {
            throw ValidationException::withMessages([$jenis => 'Tempoh '.$jenis.' belum dibuka atau telah tamat.']);
        }
    }

    // Kunci pelajar sebelum mencari deraf supaya dua permintaan serentak berkongsi rekod.
    public static function simpanDeraf(string $noKp, callable $simpan)
    {
        return DB::transaction(function () use ($noKp, $simpan) {
            $pelajar = Smoku::where('no_kp', $noKp)->lockForUpdate()->firstOrFail();
            return $simpan($pelajar);
        });
    }

    public static function terkini(int $id): ?Permohonan
    {
        $peringkat = Akademik::where('smoku_id', $id)->where('status', 1)->value('peringkat_pengajian');

        return Permohonan::where('smoku_id', $id)->latest('id')->get()
            ->first(function ($rekod) use ($peringkat) {
                $kod = explode('/', $rekod->no_rujukan_permohonan ?? '')[1] ?? '';
                return !$peringkat || $kod === '' || (int) $kod === (int) $peringkat;
            });
    }

    public static function hantarPermohonan(int $id, $perakuan): Permohonan
    {
        return DB::transaction(function () use ($id, $perakuan) {
            Smoku::whereKey($id)->lockForUpdate()->firstOrFail();
            $permohonan = self::terkini($id);
            if (!$permohonan || !in_array((int) $permohonan->status, [1, 5], true)) {
                throw ValidationException::withMessages(['permohonan' => 'Sila simpan deraf permohonan sebelum menghantar.']);
            }

            $permohonan->update([
                'perakuan' => $perakuan,
                'tarikh_hantar' => today()->toDateString(),
                'status' => 2,
            ]);
            SejarahPermohonan::create([
                'permohonan_id' => $permohonan->id,
                'smoku_id' => $id,
                'status' => 2,
            ]);

            return $permohonan;
        });
    }

    public static function padamDeraf(int $id): void
    {
        DB::transaction(function () use ($id) {
            Smoku::whereKey($id)->lockForUpdate()->firstOrFail();
            $deraf = self::terkini($id);
            abort_unless((int) $deraf?->status === 1, 403);

            DB::table('permohonan_dokumen')->where('permohonan_id', $deraf->id)->delete();
            DB::table('sejarah_permohonan')->where('permohonan_id', $deraf->id)->delete();
            $deraf->delete();

            // Rekod lama masih menggunakan butiran pelajar, waris dan akademik.
            if (Permohonan::where('smoku_id', $id)->exists()) {
                return;
            }
            DB::table('smoku_butiran_pelajar')->where('smoku_id', $id)->delete();
            DB::table('smoku_waris')->where('smoku_id', $id)->delete();
            DB::table('smoku_akademik')->where('smoku_id', $id)->where('status', 1)
                ->update(array_fill_keys([
                    'no_pendaftaran_pelajar', 'sesi', 'tarikh_mula', 'tarikh_tamat', 'sem_semasa',
                    'tempoh_pengajian', 'bil_bulan_per_sem', 'mod', 'sumber_biaya', 'sumber_lain',
                    'nama_penaja', 'penaja_lain',
                ], null));
        });
    }

    public static function batalPermohonan(int $id): void
    {
        DB::transaction(function () use ($id) {
            Smoku::whereKey($id)->lockForUpdate()->firstOrFail();
            $permohonan = self::terkini($id);
            abort_unless($permohonan && in_array((int) $permohonan->status, [1, 2, 5], true), 403);
            $permohonan->update(['status' => 9]);
            SejarahPermohonan::create([
                'smoku_id' => $id,
                'permohonan_id' => $permohonan->id,
                'status' => 9,
            ]);
        });
    }

    public static function dalamTajaan(?Akademik $akademik, ?Permohonan $permohonan): bool
    {
        return $akademik && $permohonan && in_array((int) $permohonan->status, [6, 8], true)
            && $akademik->tarikh_mula && $akademik->tarikh_tamat
            && now()->between(Carbon::parse($akademik->tarikh_mula)->startOfDay(),
                Carbon::parse($akademik->tarikh_tamat)->endOfDay());
    }

    // Pembukaan awal yang disahkan untuk pengambilan Disember 2026 sahaja.
    public static function mulaTuntutanBkoku(int $tahun, int $semester): Carbon
    {
        if ($tahun === 2026 && $semester === 2) {
            return Carbon::create(2026, 12, 1)->startOfDay();
        }

        return Carbon::create($tahun, 7, 1)->startOfDay()->addMonths(6 * ($semester - 1));
    }

    public static function simpanTuntutan(Permohonan $permohonan, string $sesi, int $semester, array $data, bool $hantar, ?int $tuntutanId = null): Tuntutan
    {
        return DB::transaction(function () use ($permohonan, $sesi, $semester, $data, $hantar, $tuntutanId) {
            $permohonan = Permohonan::whereKey($permohonan->id)->lockForUpdate()->firstOrFail();
            $id = $permohonan->smoku_id;
            $akademik = Akademik::where('smoku_id', $id)->where('status', 1)->first();
            if (!self::dalamTajaan($akademik, $permohonan)) {
                throw ValidationException::withMessages(['semester' => 'Tuntutan memerlukan tajaan yang masih aktif.']);
            }

            $rekod = Tuntutan::where('permohonan_id', $permohonan->id)->where('smoku_id', $id)
                ->latest('id')->lockForUpdate()->get();
            $akhir = $rekod->first();
            $ppk = $permohonan->program === 'PPK';
            if ($tuntutanId === null && !$ppk && (int) $akhir?->status === 5) {
                $sesi = $akhir->sesi;
                $semester = (int) $akhir->semester;
            }

            $tahun = (int) $sesi;
            if (!preg_match('~^\d{4}/\d{4}$~D', $sesi) || $sesi !== $tahun.'/'.($tahun + 1)
                || $semester < 1 || (!$ppk && $semester > 2)) {
                throw ValidationException::withMessages(['sesi' => 'Sesi atau semester tidak sah.']);
            }

            $padanan = $rekod->filter(fn ($t) => $t->sesi === $sesi && (int) $t->semester === $semester);
            if ($tuntutanId !== null) {
                $sediaAda = $rekod->find($tuntutanId);
                abort_unless($sediaAda && $sediaAda->data_migrate === null, 404);
                if (!in_array((int) $sediaAda->status, [1, 5], true)) {
                    throw ValidationException::withMessages(['tuntutan_id' => 'Tuntutan ini tidak lagi boleh dikemas kini.']);
                }
                if ($padanan->contains(fn ($t) => (int) $t->id !== $tuntutanId)) {
                    throw ValidationException::withMessages(['semester' => 'Tuntutan lain sudah wujud bagi tahun pengajian dan sesi ini. Sila semak sejarah tuntutan atau hubungi sekretariat.']);
                }
                $sediaAda->sesi = $sesi;
                $sediaAda->semester = $semester;
            } else {
                $sediaAda = $padanan->first();
            }
            if ($sediaAda && !in_array((int) $sediaAda->status, $ppk ? [1, 5, 9] : [1, 5], true)) {
                throw ValidationException::withMessages(['semester' => 'Tuntutan telah direkodkan untuk sesi dan semester ini.']);
            }

            if (!$sediaAda) {
                if (!$ppk && in_array((int) $akhir?->status, [1, 2, 3, 4], true)) {
                    throw ValidationException::withMessages(['semester' => 'Tuntutan terdahulu masih aktif.']);
                }
                $ditolak = $rekod->first(fn ($t) => (int) $t->status === 7);
                if ($ditolak && [$tahun, $semester] <= [(int) $ditolak->sesi, (int) $ditolak->semester]) {
                    throw ValidationException::withMessages(['semester' => 'Sila pilih semester selepas tuntutan Tidak Layak.']);
                }
                if ((int) $akhir?->status === 7) {
                    self::semakIklan('tuntutan');
                    // BKOKU menggunakan dua sesi setahun. PPK menggunakan semester sejak mula pengajian.
                    $mula = Carbon::parse($akademik->tarikh_mula)->startOfMonth();
                    if ($ppk) {
                        $bulan = (int) $akademik->bil_bulan_per_sem;
                        if ($bulan < 1 || $semester > 1 + intdiv((int) $mula->diffInMonths(today()), $bulan)) {
                            throw ValidationException::withMessages(['semester' => 'Semester tuntutan belum bermula.']);
                        }
                    } else {
                        $mula = self::mulaTuntutanBkoku($tahun, $semester);
                    }
                    if ($mula->isFuture() || $tahun > now()->year - (int) (now()->month < 7)) {
                        throw ValidationException::withMessages(['sesi' => 'Sesi tuntutan belum bermula.']);
                    }
                }
                $bil = $rekod->max(fn ($t) => (int) substr(strrchr((string) $t->no_rujukan_tuntutan, '/') ?: '', 1));
                $sediaAda = new Tuntutan([
                    'smoku_id' => $id,
                    'permohonan_id' => $permohonan->id,
                    'no_rujukan_tuntutan' => $permohonan->no_rujukan_permohonan.'/'.($bil + 1),
                    'sesi' => $sesi,
                    'semester' => $semester,
                ]);
            }

            $dikembalikan = (int) $sediaAda->status === 5;
            $sediaAda->fill($data);
            if ($hantar && (!$dikembalikan || $ppk)) {
                $sediaAda->tarikh_hantar = today()->toDateString();
            }
            $sediaAda->status = $hantar ? 2 : ($dikembalikan ? 5 : 1);
            $sediaAda->save();
            if ($hantar) {
                SejarahTuntutan::create([
                    'tuntutan_id' => $sediaAda->id,
                    'smoku_id' => $id,
                    'status' => 2,
                    'dilaksanakan_oleh' => Auth::id(),
                ]);
            }

            return $sediaAda;
        });
    }
}
