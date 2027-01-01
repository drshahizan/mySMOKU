<?php

namespace App\Http\Controllers;

use App\Rules\DokumenUpload;

use App\Mail\PengesahanCGPA;

use App\Http\Controllers\Controller;
use App\Mail\PermohonanHantar;
use Illuminate\Http\Request;
use App\Models\ButiranPelajar;
use App\Models\Waris;
use App\Models\Akademik;
use App\Models\Permohonan;
use App\Services\PermohonanSemula;
use App\Models\User;
use App\Models\Smoku;
use App\Models\InfoIpt;
use App\Models\PeringkatPengajian;
use App\Models\Kursus;
use App\Models\Mod;
use App\Models\SumberBiaya;
use App\Models\Penaja;
use App\Models\SejarahPermohonan;
use App\Models\SejarahTuntutan;
use App\Models\JenisOku;
use App\Models\Dokumen;
use App\Models\Peperiksaan;
use App\Models\Hubungan;
use App\Models\Negeri;
use App\Models\Bandar;
use App\Models\Agama;
use App\Models\Dun;
use App\Models\EmelKemaskini;
use App\Models\JumlahTuntutan;
use App\Models\Keturunan;
use App\Models\Parlimen;
use App\Models\Saringan;
use App\Models\TamatPengajian;
use Carbon\Carbon;
use DateInterval;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Fluent;

class PermohonanController extends Controller
{
    public function permohonan()
    {
        $smoku_id = Smoku::where('no_kp',Auth::user()->no_kp)->first();

        $akademikmqa = Akademik::leftJoin('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'smoku_akademik.id_institusi')
            ->leftJoin('bk_peringkat_pengajian', 'bk_peringkat_pengajian.kod_peringkat', '=', 'smoku_akademik.peringkat_pengajian')
            ->where('smoku_id', $smoku_id->id)
            ->where('smoku_akademik.status', 1)
            ->select('smoku_akademik.*', 'bk_info_institusi.*', 'bk_peringkat_pengajian.*', 'smoku_akademik.status as akademik_status')
            ->first();

        $mod = Mod::all()->sortBy('kod_mod');
        $keturunan = Keturunan::all()->sortBy('id');
        $biaya = SumberBiaya::all()->sortBy('id');
        $penaja = Penaja::orderby("penaja","asc")->get();
        $penajaArray = $penaja->toArray();
        $hubungan = Hubungan::all()->sortBy('kod_hubungan');
        $negeri = Negeri::orderby("kod_negeri","asc")->select('id','negeri','kod_negeri')->get();
        $bandar = Bandar::orderby("id","asc")->select('id','bandar')->get();
        $agama = Agama::orderby("id","asc")->select('id','agama')->get();
        $infoipt = InfoIpt::all()->where('jenis_institusi','IPTS')->sortBy('nama_institusi');

        $baseViewData = compact('hubungan','negeri','bandar','agama','infoipt','mod','biaya','penaja','penajaArray','keturunan');

        $peringkat_pengajian = $akademikmqa->peringkat_pengajian;
        $permohonan = Permohonan::where('smoku_id', $smoku_id->id)
            ->where(function ($q) use ($peringkat_pengajian) {
                $q->whereRaw("
                    CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED) = ?
                ", [$peringkat_pengajian])
                ->orWhereRaw("
                    NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan,'/',2),'/',-1), '') IS NULL
                ");
            })
            ->orderBy('id', 'desc')
            ->first();
        
        if ((int) $permohonan?->status === 7) {
            PermohonanSemula::semakIklan('permohonan');
        }

        $baharu = !$permohonan || (int) $permohonan->status < 1
            || in_array((int) $permohonan->status, [7, 9], true);
        $rekodDokumen = $permohonan;
        $tamatPengajian = false;

        if (!$baharu && !in_array((int) $permohonan->status, [2, 3, 4, 6, 8], true)
            && TamatPengajian::where('permohonan_id', $permohonan->id)->exists()) {
            $tamatPengajian = true;
            $rekodDokumen = Permohonan::where('smoku_id', $smoku_id->id)
                ->where('id', '!=', $permohonan->id)
                ->latest('id')->first();
            $baharu = $rekodDokumen === null;
        }

        $dokumen = collect();
        $saringan = null;
        if ($baharu) {
            $smoku = Smoku::join('bk_jantina','bk_jantina.kod_jantina','=','smoku.jantina')
                ->leftJoin('bk_keturunan', 'bk_keturunan.kod_keturunan', '=', 'smoku.keturunan')
                ->leftJoin('bk_hubungan','bk_hubungan.kod_hubungan','=','smoku.hubungan_waris')
                ->join('bk_jenis_oku','bk_jenis_oku.kod_oku','=','smoku.kategori')
                ->where('smoku.id', $smoku_id->id)
                ->firstOrFail(['smoku.*', 'bk_jantina.*', 'bk_keturunan.*', 'bk_hubungan.*', 'bk_jenis_oku.*']);
            $butiranPelajar = $this->butiranBaharu($smoku, $akademikmqa, $negeri);
        } else {
            $butiranPelajar = ButiranPelajar::with([
                'smoku.jantinaRelation', 'smoku.keturunanRelation', 'smoku.okuRelation',
                'waris', 'akademik', 'parlimenRelation',
            ])
                ->where('smoku_id', $smoku_id->id)
                ->whereHas('akademik')
                ->when($tamatPengajian, fn ($q) => $q->whereHas('permohonan', fn ($p) => $p->where('status', '!=', 6)))
                ->first();

            $butiranPelajar = $this->hydrateButiranPelajarForView($butiranPelajar, $permohonan);
            $dokumen = Dokumen::where('permohonan_id', $rekodDokumen->id)->get();
            $saringan = DB::table('permohonan_saringan')->where('permohonan_id', $permohonan->id)
                ->latest('id')->value('catatan_salinan_dokumen');
        }

        $dikunci = !$baharu && !in_array((int) $permohonan->status, [1, 5], true);
        $bolehHantar = $baharu || in_array($permohonan->status, [1, 5, 9]);

        return view('permohonan.pelajar.permohonan', array_merge($baseViewData, compact(
            'baharu', 'butiranPelajar', 'dokumen', 'permohonan', 'saringan', 'dikunci', 'bolehHantar'
        )));
    }

    private function butiranBaharu(Smoku $smoku, Akademik $akademik, $negeri): Fluent
    {
        $tetap = $this->pecahAlamatSmoku($smoku->alamat_tetap, $negeri);
        $surat = $this->pecahAlamatSmoku($smoku->alamat_surat_menyurat, $negeri);
        $tahun = (int) substr($smoku->no_kp, 0, 2);
        $kod = substr($smoku->no_kp, 6, 2);
        $lahir = $negeri->first(fn ($item) => in_array($kod, explode(',', $item->kod_negeri)));

        return new Fluent(array_merge($smoku->only([
            'nama', 'no_kp', 'tarikh_lahir', 'kod_jantina', 'jantina', 'kod_keturunan',
            'no_daftar_oku', 'kecacatan', 'kod_oku', 'nama_waris', 'hubungan_waris',
            'tel_bimbit_waris', 'pekerjaan_waris',
        ]), [
            'umur' => now()->year - ($tahun <= 21 ? 2000 + $tahun : 1900 + $tahun),
            'negeri_lahir' => $lahir?->id,
            'alamat_tetap_baru' => $tetap['alamat'],
            'alamat_tetap_negeri' => $tetap['negeri'],
            'alamat_tetap_bandar' => $tetap['bandar'],
            'bandar_asal' => $tetap['nama_bandar'],
            'alamat_tetap_poskod' => $tetap['poskod'],
            'alamat_surat_baru' => $surat['alamat'],
            'alamat_surat_negeri' => $surat['negeri'],
            'alamat_surat_bandar' => $surat['bandar'],
            'alamat_surat_poskod' => $surat['poskod'],
            'emel' => $smoku->email,
            'tel_bimbit_baru' => $smoku->tel_bimbit,
            'tel_rumah_baru' => $smoku->tel_rumah,
            'status_pekerjaan_baru' => $smoku->status_pekerjaan,
            'pekerjaan_baru' => $smoku->pekerjaan,
            'pendapatan_baru' => $smoku->pendapatan,
            'id_institusi' => $akademik->id_institusi,
            'peringkat_pengajian' => $akademik->kod_peringkat,
            'nama_kursus' => $akademik->nama_kursus,
        ]));
    }

    private function pecahAlamatSmoku(?string $alamat, $negeri): array
    {
        $alamat ??= '';
        $poskod = '';
        $state = $city = null;
        if (preg_match('/\b\d{5}\b/', $alamat, $padanan)) {
            $poskod = $padanan[0];
            $lokasi = explode($poskod, $alamat, 2)[1];
            $state = $negeri->first(fn ($item) => stripos($lokasi, $item->negeri) !== false);
            if ($state) {
                $city = DB::table('bk_bandar')->where('negeri_id', $state->id)->orderBy('id')
                    ->get(['id', 'bandar'])->first(fn ($item) => stripos($lokasi, $item->bandar) !== false);
            }
        }

        $buang = array_filter([$poskod, $state?->negeri, $city?->bandar, 'W.P.', 'WILAYAH PERSEKUTUAN']);
        return [
            'alamat' => preg_replace('/\s+/', ' ', trim(str_replace($buang, '', $alamat))),
            'negeri' => $state?->id,
            'bandar' => $city?->id,
            'nama_bandar' => $city?->bandar,
            'poskod' => $poskod,
        ];
    }

    private function hydrateButiranPelajarForView(?ButiranPelajar $butiranPelajar, ?Permohonan $permohonan): ?ButiranPelajar
    {
        if (!$butiranPelajar) {
            $butiranPelajar = new ButiranPelajar([
                'smoku_id' => $permohonan?->smoku_id,
            ]);

            $butiranPelajar->load([
                'smoku.jantinaRelation',
                'smoku.keturunanRelation',
                'smoku.okuRelation',
                'waris',
                'akademik',
                'parlimenRelation',
            ]);
        }

        $smoku = $butiranPelajar->smoku;
        $waris = $butiranPelajar->waris;
        $akademik = $butiranPelajar->akademik;
        $jantina = $smoku?->jantinaRelation;
        $keturunan = $smoku?->keturunanRelation;
        $oku = $smoku?->okuRelation;
        $parlimen = $butiranPelajar->parlimenRelation;
        $useFallback = static fn ($value, $fallback) => $value !== null && $value !== ''
            ? $value
            : $fallback;

        $butiranPelajar->setAttribute('nama', $smoku?->nama);
        $butiranPelajar->setAttribute('no_kp', $smoku?->no_kp);
        $butiranPelajar->setAttribute('tarikh_lahir', $smoku?->tarikh_lahir);
        $butiranPelajar->setAttribute('umur', $smoku?->umur);
        $butiranPelajar->setAttribute('kod_jantina', $jantina?->kod_jantina);
        $butiranPelajar->setAttribute('jantina', $jantina?->jantina);
        $butiranPelajar->setAttribute('kod_keturunan', $keturunan?->id ?? $smoku?->keturunan);
        $butiranPelajar->setAttribute('no_daftar_oku', $smoku?->no_daftar_oku);
        $butiranPelajar->setAttribute('kecacatan', $oku?->kecacatan);
        $butiranPelajar->setAttribute('kod_oku', $oku?->kod_oku);
        $butiranPelajar->setAttribute('id_parlimen', $parlimen?->id ?? $butiranPelajar->parlimen);

        $gunaAlamatTetapLegacy = ($butiranPelajar->alamat_tetap === null || $butiranPelajar->alamat_tetap === '')
            && filled($smoku?->alamat_tetap);
        $gunaAlamatSuratLegacy = ($butiranPelajar->alamat_surat_menyurat === null || $butiranPelajar->alamat_surat_menyurat === '')
            && filled($smoku?->alamat_surat_menyurat);
        $alamatTetap = $useFallback($butiranPelajar->alamat_tetap, $smoku?->alamat_tetap);
        $alamatSurat = $useFallback($butiranPelajar->alamat_surat_menyurat, $smoku?->alamat_surat_menyurat);

        $butiranPelajar->setAttribute('tel_bimbit_baru', $useFallback($butiranPelajar->tel_bimbit, $smoku?->tel_bimbit));
        $butiranPelajar->setAttribute('status_pekerjaan_baru', $useFallback($butiranPelajar->status_pekerjaan, $smoku?->status_pekerjaan));
        $butiranPelajar->setAttribute('pekerjaan_baru', $useFallback($butiranPelajar->pekerjaan, $smoku?->pekerjaan));
        $butiranPelajar->setAttribute('pendapatan_baru', $useFallback($butiranPelajar->pendapatan, $smoku?->pendapatan));
        $butiranPelajar->setAttribute('tel_rumah_baru', $useFallback($butiranPelajar->tel_rumah, $smoku?->tel_rumah));
        $butiranPelajar->setAttribute('emel', $useFallback($butiranPelajar->emel, $smoku?->email));

        [
            $butiranPelajar->alamat_tetap_negeri,
            $butiranPelajar->alamat_tetap_bandar,
            $butiranPelajar->alamat_tetap_poskod,
        ] = $this->resolveAddressParts(
            $alamatTetap,
            $butiranPelajar->alamat_tetap_negeri,
            $butiranPelajar->alamat_tetap_bandar,
            $butiranPelajar->alamat_tetap_poskod
        );

        [
            $butiranPelajar->alamat_surat_negeri,
            $butiranPelajar->alamat_surat_bandar,
            $butiranPelajar->alamat_surat_poskod,
        ] = $this->resolveAddressParts(
            $alamatSurat,
            $butiranPelajar->alamat_surat_negeri,
            $butiranPelajar->alamat_surat_bandar,
            $butiranPelajar->alamat_surat_poskod
        );

        $butiranPelajar->setAttribute(
            'alamat_tetap_baru',
            $gunaAlamatTetapLegacy
                ? $this->stripResolvedAddressParts(
                    $alamatTetap,
                    $butiranPelajar->alamat_tetap_negeri,
                    $butiranPelajar->alamat_tetap_bandar,
                    $butiranPelajar->alamat_tetap_poskod
                )
                : $alamatTetap
        );
        $butiranPelajar->setAttribute(
            'alamat_surat_baru',
            $gunaAlamatSuratLegacy
                ? $this->stripResolvedAddressParts(
                    $alamatSurat,
                    $butiranPelajar->alamat_surat_negeri,
                    $butiranPelajar->alamat_surat_bandar,
                    $butiranPelajar->alamat_surat_poskod
                )
                : $alamatSurat
        );

        $butiranPelajar->setAttribute('nama_waris', $waris?->nama_waris);
        $butiranPelajar->setAttribute('no_kp_waris', $waris?->no_kp_waris);
        $butiranPelajar->setAttribute('no_pasport_waris', $waris?->no_pasport_waris);
        $butiranPelajar->setAttribute('hubungan_waris', $waris?->hubungan_waris);
        $butiranPelajar->setAttribute('hubungan_lain_waris', $waris?->hubungan_lain_waris);
        $butiranPelajar->setAttribute('tel_bimbit_waris', $waris?->tel_bimbit_waris);
        $butiranPelajar->setAttribute('alamat_waris', $waris?->alamat_waris);
        $butiranPelajar->setAttribute('alamat_negeri_waris', $waris?->alamat_negeri_waris);
        $butiranPelajar->setAttribute('alamat_bandar_waris', $waris?->alamat_bandar_waris);
        $butiranPelajar->setAttribute('alamat_poskod_waris', $waris?->alamat_poskod_waris);
        $butiranPelajar->setAttribute('pekerjaan_waris', $waris?->pekerjaan_waris);
        $butiranPelajar->setAttribute('pendapatan_waris', $waris?->pendapatan_waris);

        $butiranPelajar->setAttribute('id_institusi', $akademik?->id_institusi);
        $butiranPelajar->setAttribute('nama_kursus', $akademik?->nama_kursus);
        $butiranPelajar->setAttribute('peringkat_pengajian', $akademik?->peringkat_pengajian);
        $butiranPelajar->setAttribute('mod', $akademik?->mod);
        $butiranPelajar->setAttribute('tempoh_pengajian', $akademik?->tempoh_pengajian);
        $butiranPelajar->setAttribute('bil_bulan_per_sem', $akademik?->bil_bulan_per_sem);
        $butiranPelajar->setAttribute('sesi', $akademik?->sesi);
        $butiranPelajar->setAttribute('no_pendaftaran_pelajar', $akademik?->no_pendaftaran_pelajar);
        $butiranPelajar->setAttribute('tarikh_mula', $akademik?->tarikh_mula);
        $butiranPelajar->setAttribute('tarikh_tamat', $akademik?->tarikh_tamat);
        $butiranPelajar->setAttribute('sem_semasa', $akademik?->sem_semasa);
        $butiranPelajar->setAttribute('sumber_biaya', $akademik?->sumber_biaya);
        $butiranPelajar->setAttribute('sumber_lain', $akademik?->sumber_lain);
        $butiranPelajar->setAttribute('nama_penaja', $akademik?->nama_penaja);
        $butiranPelajar->setAttribute('penaja_lain', $akademik?->penaja_lain);

        $butiranPelajar->setAttribute('status', $permohonan?->status);
        $butiranPelajar->setAttribute('perakuan', $permohonan?->perakuan);
        $butiranPelajar->setAttribute('amaun_yuran', $permohonan?->amaun_yuran);
        $butiranPelajar->setAttribute('amaun_wang_saku', $permohonan?->amaun_wang_saku);

        return $butiranPelajar;
    }

    private function resolveAddressParts(?string $address, $negeriId, $bandarId, $poskod): array
    {
        $address = trim((string) $address);

        if ($address === '') {
            return [$negeriId, $bandarId, $poskod];
        }

        if (empty($poskod) && preg_match('/\b(\d{5})\b/', $address, $matches)) {
            $poskod = $matches[1];
        }

        if (empty($negeriId)) {
            $normalizedAddress = Str::upper($address);
            $matchedNegeri = Negeri::all()
                ->sortByDesc(fn ($item) => strlen($item->negeri))
                ->first(fn ($item) => Str::contains($normalizedAddress, Str::upper($item->negeri)));

            if ($matchedNegeri) {
                $negeriId = $matchedNegeri->id;
            }
        }

        if (empty($bandarId) && !empty($negeriId)) {
            $negeri = Negeri::find($negeriId);
            $normalizedAddress = Str::upper($address);
            $matchedBandar = Bandar::where(function ($query) use ($negeriId, $negeri) {
                    $query->where('negeri_id', $negeriId);

                    if ($negeri?->kod_negeri) {
                        $query->orWhere('negeri_id', $negeri->kod_negeri);
                    }
                })
                ->get(['id', 'bandar'])
                ->sortByDesc(fn ($item) => strlen($item->bandar))
                ->first(fn ($item) => Str::contains($normalizedAddress, Str::upper($item->bandar)));

            if ($matchedBandar) {
                $bandarId = $matchedBandar->id;
            }
        }

        return [$negeriId, $bandarId, $poskod];
    }

    private function stripResolvedAddressParts(?string $address, $negeriId, $bandarId, $poskod): string
    {
        $address = (string) $address;
        $negeri = $negeriId ? Negeri::find($negeriId) : null;
        $bandar = $bandarId ? Bandar::find($bandarId) : null;
        $parts = array_filter([
            $poskod,
            $bandar?->bandar,
            $negeri?->negeri,
            'WILAYAH PERSEKUTUAN',
            'W.P.',
        ], fn ($part) => filled($part));

        foreach ($parts as $part) {
            $address = preg_replace('/' . preg_quote(trim((string) $part), '/') . '/iu', ' ', $address);
        }

        $address = preg_replace('/\s*,\s*,+/', ', ', $address);
        $address = preg_replace('/\s+/', ' ', $address);

        return trim($address, " \t\n\r\0\x0B,");
    }

    public function getBandar($idnegeri=0)
    {
        $kodNegeri = Negeri::where('id', $idnegeri)->value('kod_negeri');

        $bandarData['data'] = Bandar::orderby("bandar", "asc")
            ->select('id', 'bandar', 'negeri_id')
            ->when($kodNegeri, function ($query) use ($idnegeri, $kodNegeri) {
                $query->where(function ($q) use ($idnegeri, $kodNegeri) {
                    $q->where('negeri_id', $idnegeri)
                      ->orWhere('negeri_id', $kodNegeri);
                });
            }, function ($query) use ($idnegeri) {
                $query->where('negeri_id', $idnegeri);
            })
            ->get();

        return response()->json($bandarData);

    }

    public function getParlimen($idnegeri=0)
    {

        $parlimenData['data'] = Parlimen::orderby("parlimen","asc")
         ->select('id','kod_parlimen','parlimen','negeri_id')
         ->where('negeri_id',$idnegeri)
         ->get();

         return response()->json($parlimenData);

    }

    public function getDun($idparlimen=0)
    {

        $dunData['data'] = Dun::orderby("id","asc")
         ->select('id','kod_dun','dun')
         ->where('parlimen_id',$idparlimen)
         ->get();

         return response()->json($dunData);

    }

    public function peringkat($ipt=0)
    {

        $peringkatData['data'] = Kursus::select('bk_kursus.kod_peringkat','bk_peringkat_pengajian.peringkat')
            ->join('bk_peringkat_pengajian', function ($join) {
                $join->on('bk_kursus.kod_peringkat', '=', 'bk_peringkat_pengajian.kod_peringkat');
            })
            ->where('id_institusi',$ipt)
            ->groupBy('bk_kursus.kod_peringkat','bk_peringkat_pengajian.peringkat')
            ->get();

        return response()->json($peringkatData);

    }

    public function kursus($kodperingkat=0,$ipt=0)
    {

        $kursusData['data'] = Kursus::orderby("nama_kursus","asc")
            // ->select('id_institusi','kod_peringkat','nama_kursus')
            ->where('kod_peringkat',$kodperingkat)
            ->where('id_institusi',$ipt)
            ->get();

        return response()->json($kursusData);

    }

    public function getPenaja($sumber)
    {
        $penajaData['data'] = Penaja::orderby("penaja", "asc")
            ->select('id', 'sumber_id', 'penaja')
            ->where('sumber_id', $sumber)
            ->get();

        // Add "LAIN-LAIN" option to the penaja data
        $lainLainOption = [
            'id' => 99, // Replace with an appropriate ID
            'sumber_id' => $sumber, // Adjust as needed
            'penaja' => 'LAIN-LAIN',
        ];

        $penajaData['data']->push($lainLainOption);

        return response()->json($penajaData);
    }

    public function fetchAmaun()
    {
        $amaun_yuran = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Yuran')->first();
        $amaun_wang_saku = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Wang Saku')->first();

        return response()->json([
            'amaun_yuran' => $amaun_yuran ? $amaun_yuran->jumlah : null,
            'amaun_wang_saku' => $amaun_wang_saku ? $amaun_wang_saku->jumlah : null
        ]);
    }

    private function upsertButiranPelajar(Request $request, int $smokuId): void
    {
        $butiranPelajar = ButiranPelajar::firstOrNew(['smoku_id' => $smokuId]);
        $butiranPelajar->forceFill([
            'negeri_lahir' => $request->negeri_lahir,
            'agama' => $request->agama,
            'alamat_tetap' => $request->alamat_tetap,
            'alamat_tetap_negeri' => $request->alamat_tetap_negeri,
            'alamat_tetap_bandar' => $request->alamat_tetap_bandar,
            'alamat_tetap_poskod' => $request->alamat_tetap_poskod,
            'parlimen' => $request->parlimen,
            'dun' => $request->dun,
            'alamat_surat_menyurat' => $request->alamat_surat_menyurat,
            'alamat_surat_negeri' => $request->alamat_surat_negeri,
            'alamat_surat_bandar' => $request->alamat_surat_bandar,
            'alamat_surat_poskod' => $request->alamat_surat_poskod,
            'tel_bimbit' => $request->tel_bimbit,
            'tel_rumah' => $request->tel_rumah,
            'no_akaun_bank' => $request->no_akaun_bank,
            'emel' => $request->emel,
            'status_pekerjaan' => $request->status_pekerjaan,
            'pekerjaan' => $request->pekerjaan,
            'pendapatan' => $request->pendapatan,
        ]);
        $butiranPelajar->save();
    }

    public function simpanPermohonan(Request $request)
    {   
        return PermohonanSemula::simpanDeraf(Auth::user()->no_kp,
            fn (Smoku $smoku_id) => $this->simpanDeraf($request, $smoku_id));
    }

    private function simpanDeraf(Request $request, Smoku $smoku_id)
    {
        $semasa = PermohonanSemula::terkini($smoku_id->id);
        abort_if($semasa && !in_array((int) $semasa->status, [1, 5, 7, 9], true), 403);

        Smoku::updateOrCreate(
            ['id' => $smoku_id->id],
            [
                'umur' => $request->umur,
                'email' => $request->emel,
                'keturunan' => $request->keturunan,
            ]
        );

        $butiranPelajar = ButiranPelajar::firstOrNew(['smoku_id' => $smoku_id->id]);

        $butiranPelajar->negeri_lahir = $request->negeri_lahir;
        $butiranPelajar->agama = $request->agama;
        $butiranPelajar->alamat_tetap = strtoupper($request->alamat_tetap);
        $butiranPelajar->alamat_tetap_negeri = $request->alamat_tetap_negeri;
        $butiranPelajar->alamat_tetap_bandar = $request->alamat_tetap_bandar;
        $butiranPelajar->alamat_tetap_poskod = $request->alamat_tetap_poskod;
        $butiranPelajar->parlimen = $request->parlimen;
        $butiranPelajar->dun = $request->dun;
        $butiranPelajar->alamat_surat_menyurat = strtoupper($request->alamat_surat_menyurat);
        $butiranPelajar->alamat_surat_negeri = $request->alamat_surat_negeri;
        $butiranPelajar->alamat_surat_bandar = $request->alamat_surat_bandar;
        $butiranPelajar->alamat_surat_poskod = $request->alamat_surat_poskod;
        $butiranPelajar->tel_bimbit = str_replace('-', '', $request->tel_bimbit);
        $butiranPelajar->tel_rumah = str_replace('-', '', $request->tel_rumah);
        $butiranPelajar->no_akaun_bank = $request->no_akaun_bank;
        $butiranPelajar->emel = $request->emel;
        $butiranPelajar->status_pekerjaan = $request->status_pekerjaan;
        $butiranPelajar->pekerjaan = strtoupper($request->pekerjaan);
        $butiranPelajar->pendapatan = $request->pendapatan;

        $butiranPelajar->save();

        $waris = Waris::firstOrNew(['smoku_id' => $smoku_id->id]);

        $waris->nama_waris = strtoupper($request->nama_waris);
        $waris->no_kp_waris = $request->no_kp_waris;
        $waris->no_pasport_waris = $request->no_pasport_waris;
        $waris->hubungan_waris = $request->hubungan_waris;
        $waris->hubungan_lain_waris = $request->hubungan_lain_waris;
        $waris->tel_bimbit_waris = str_replace('-', '', $request->tel_bimbit_waris);
        $waris->alamat_waris = strtoupper($request->alamat_waris);
        $waris->alamat_negeri_waris = $request->alamat_negeri_waris;
        $waris->alamat_bandar_waris = $request->alamat_bandar_waris;
        $waris->alamat_poskod_waris = $request->alamat_poskod_waris;
        $waris->pekerjaan_waris = strtoupper($request->pekerjaan_waris);
        $waris->pendapatan_waris = $request->pendapatan_waris;

        $waris->save();

        // Retrieve or create a Akademik record based on smoku_id
        $akademik = Akademik::where('smoku_id', $smoku_id->id)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->first();

        if (!$akademik) {
            $akademik = new Akademik();
            $akademik->smoku_id = $smoku_id->id;
            $akademik->status = 1;
        }

        // Update or create an Akademik record based on smoku_id
        //140126
        // Akademik::updateOrCreate(
        //     ['smoku_id' => $smoku_id->id, 'status' => 1], // Condition to find the record
        //     [
        //         'id_institusi' => $request->id_institusi,
        //         'nama_kursus' => $request->nama_kursus,
        //         'mod' => $request->mod,
        //         'tempoh_pengajian' => $request->tempoh_pengajian,
        //         'bil_bulan_per_sem' => $request->bil_bulan_per_sem,
        //         'sesi' => $request->sesi,
        //         'no_pendaftaran_pelajar' => $request->no_pendaftaran_pelajar,
        //         'tarikh_mula' => $request->tarikh_mula,
        //         'tarikh_tamat' => $request->tarikh_tamat,
        //         'sem_semasa' => $request->sem_semasa,
        //         'sumber_biaya' => $request->sumber_biaya,
        //         'sumber_lain' => $request->sumber_lain,
        //         'nama_penaja' => $request->nama_penaja,
        //         'penaja_lain' => $request->penaja_lain,
        //         'status' => '1',
        //     ]
        // );

        $akademik->id_institusi = $request->id_institusi;
        $akademik->nama_kursus = $request->nama_kursus;
        $akademik->peringkat_pengajian = $request->peringkat_pengajian;
        $akademik->mod = $request->mod;
        $akademik->tempoh_pengajian = $request->tempoh_pengajian;
        $akademik->bil_bulan_per_sem = $request->bil_bulan_per_sem;
        $akademik->sesi = $request->sesi;
        $akademik->no_pendaftaran_pelajar = $request->no_pendaftaran_pelajar;
        $akademik->tarikh_mula = $request->tarikh_mula;
        $akademik->tarikh_tamat = $request->tarikh_tamat;
        $akademik->sem_semasa = $request->sem_semasa;
        $akademik->sumber_biaya = $request->sumber_biaya;
        $akademik->sumber_lain = $request->sumber_lain;
        $akademik->nama_penaja = $request->nama_penaja;
        $akademik->penaja_lain = $request->penaja_lain;

        $akademik->save();

        $peringkat_pengajian = $akademik->peringkat_pengajian;

        $permohonan = Permohonan::where('smoku_id', $smoku_id->id)
            ->where(function ($q) use ($peringkat_pengajian) {
                $q->whereRaw("
                    CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED) = ?
                ", [$peringkat_pengajian])
                ->orWhereRaw("
                    NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan,'/',2),'/',-1), '') IS NULL
                ");
            })
            ->orderBy('id', 'desc')
            ->first();

        $isNewPermohonan = false; 

        if ((int) $permohonan?->status === 7) {
            PermohonanSemula::semakIklan('permohonan');
        }

        abort_if($permohonan && !in_array((int) $permohonan->status, [1, 5, 7, 9], true), 403);
        if (!$permohonan || in_array((int) $permohonan->status, [7, 9], true)) {
            $permohonan = Permohonan::create(
                [   'smoku_id' => $smoku_id->id,
                    'no_rujukan_permohonan' => 'B'.'/'.$request->peringkat_pengajian.'/'.Auth::user()->no_kp,
                    'program' => 'BKOKU',
                    'yuran' => $request->yuran,
                    'amaun_yuran' => number_format($request->amaun_yuran, 2, '.', ''),
                    'wang_saku' => $request->wang_saku,
                    'amaun_wang_saku' => number_format($request->amaun_wang_saku, 2, '.', ''),
                    'perakuan' => $request->perakuan,
                    'status' => 1,
                ]
            );
            $isNewPermohonan = true;
        } elseif ($permohonan->status == 1) {
            $permohonan->update([
                'no_rujukan_permohonan' => 'B/'.$request->peringkat_pengajian.'/'.Auth::user()->no_kp,
                'program' => 'BKOKU',
                'yuran' => $request->yuran,
                'amaun_yuran' => number_format($request->amaun_yuran, 2, '.', ''),
                'wang_saku' => $request->wang_saku,
                'amaun_wang_saku' => number_format($request->amaun_wang_saku, 2, '.', ''),
                'perakuan' => $request->perakuan,
                // status kekal 1
            ]);
        } 

        if ($isNewPermohonan) {
            SejarahPermohonan::create([
                'smoku_id' => $smoku_id->id,
                'permohonan_id' => $permohonan->id,
                'status' => 1,
            ]);
        }

    }

    private const DOKUMEN = [
        'akaunBank' => 1, 'suratTawaran' => 2, 'invoisResit' => 3, 'akuanPendapatan' => 5,
    ];

    private function semakDokumen(Request $request): void
    {
        $fail = DokumenUpload::rules('nullable|file|max:2048|mimes:pdf,jpg,jpeg,png');
        $rules = ['dokumen' => 'sometimes|array', 'dokumen.*' => $fail];
        foreach (self::DOKUMEN as $nama => $jenis) {
            $rules[$nama] = $fail;
            $rules["nota_$nama"] = 'nullable|string';
        }
        $request->validate($rules);
    }

    public function simpanDokumenDeraf(Request $request)
    {
        $this->semakDokumen($request);
        $pautan = $this->prosesDokumen($request, false);

        return response()->json(['dokumen' => $pautan]);
    }

    public function muatTurunDeraf(int $jenis)
    {
        $pelajar = Smoku::where('no_kp', Auth::user()->no_kp)->firstOrFail();
        $deraf = PermohonanSemula::terkini($pelajar->id);
        abort_unless((int) $deraf?->status === 1 && in_array($jenis, self::DOKUMEN, true), 404);
        $dok = Dokumen::where('permohonan_id', $deraf->id)->where('id_dokumen', $jenis)->firstOrFail();
        $path = "deraf-permohonan/{$deraf->id}/" . basename($dok->dokumen);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, array_search($jenis, self::DOKUMEN) . '.' . pathinfo($path, PATHINFO_EXTENSION));
    }

    private function prosesDokumen(Request $request, bool $hantar): array
    {
        $disk = Storage::disk('local');
        $baru = [];
        $lama = [];
        $pautan = [];

        try {
            PermohonanSemula::simpanDeraf(Auth::user()->no_kp, function (Smoku $pelajar) use (
                $request, $hantar, $disk, &$baru, &$lama, &$pautan
            ) {
                $rekod = PermohonanSemula::terkini($pelajar->id);
                if (!$rekod || !in_array((int) $rekod->status, $hantar ? [1, 5] : [1], true)) {
                    throw ValidationException::withMessages(['permohonan' => 'Draf tidak tersedia. Sila buka semula permohonan.']);
                }

                $folder = "deraf-permohonan/{$rekod->id}";
                $deraf = (int) $rekod->status === 1;
                $dokumen = Dokumen::where('permohonan_id', $rekod->id)->get()->keyBy('id_dokumen');
                foreach (self::DOKUMEN as $nama => $jenis) {
                    $dok = $dokumen->get($jenis);
                    $fail = $request->file($nama);
                    $asal = $dok ? $folder . '/' . basename($dok->dokumen) : null;
                    $tersimpan = $asal && $disk->exists($asal);
                    $wajib = $hantar && $deraf && !$rekod->data_migrate && in_array($jenis, [1, 2], true);
                    if (!$fail && !$tersimpan) {
                        if ($wajib || ($deraf && $dok)) {
                            throw ValidationException::withMessages([$nama => "Sila muat naik semula dokumen $nama."]);
                        }
                        continue;
                    }

                    $dok ??= new Dokumen(['permohonan_id' => $rekod->id, 'id_dokumen' => $jenis]);
                    if ($fail || $hantar) {
                        $ext = strtolower($fail ? $fail->getClientOriginalExtension() : pathinfo($asal, PATHINFO_EXTENSION));
                        $filename = Str::uuid() . '.' . $ext;
                        if ($hantar) {
                            $target = public_path('assets/dokumen/permohonan');
                            $baru[] = $target . '/' . $filename;
                            if ($fail) {
                                $fail->move($target, $filename);
                            } elseif (!copy($disk->path($asal), $target . '/' . $filename)) {
                                throw new \RuntimeException('Gagal menyalin dokumen draf.');
                            }
                        } else {
                            $baru[] = $disk->path("$folder/$filename");
                            if (!$disk->putFileAs($folder, $fail, $filename)) {
                                throw new \RuntimeException('Gagal menyimpan dokumen draf.');
                            }
                        }
                        if ($tersimpan) {
                            $lama[] = $asal;
                        }
                        $dok->dokumen = $filename;
                    }
                    if ($request->has("nota_$nama")) {
                        $dok->catatan = $request->input("nota_$nama");
                    }
                    if ($jenis === 5) {
                        $dok->jenis_dokumen = 'akuan_pendapatan';
                    }
                    $dok->save();
                    if (!$hantar) {
                        $pautan[$nama] = route('permohonan.dokumen.deraf', $jenis);
                    }
                }

                if ($hantar) {
                    PermohonanSemula::hantarPermohonan($pelajar->id, $request->perakuan);
                    $this->upsertButiranPelajar($request, $pelajar->id);
                }
            });
        } catch (\Throwable $e) {
            // Perubahan fail tidak dipulihkan oleh transaksi pangkalan data.
            File::delete($baru);
            throw $e;
        }

        if ($lama) {
            $disk->delete($lama);
        }
        return $pautan;
    }

    public function hantarPermohonan(Request $request)
    {
        $this->semakDokumen($request);
        $this->prosesDokumen($request, true);
        $smoku_id = Smoku::where('no_kp', Auth::user()->no_kp)->firstOrFail();

        //emel kepada sekretariat
        // $user_sekretariat = User::where('tahap',3)->first();
        // $cc = $user_sekretariat->email;


        // COMMENT PROD
        $catatan = "testing";
        $emel = EmelKemaskini::where('emel_id',13)->first();

        if (empty($invalidEmails)) 
        {
            Mail::to($smoku_id->email)->send(new PermohonanHantar($catatan,$emel));
        } 
        else {
            foreach ($invalidEmails as $invalidEmail) {
                 Log::error('Invalid email address: ' . $invalidEmail);
            }
        }
        
            
        return redirect()->route('pelajar.dashboard')->with('message', 'Permohonan anda telah dihantar.');
    }

    public function download(Request $request,$file)
    {   
        return response()->download(public_path('assets/dokumen/permohonan/'.$file));
    }

    public function kemaskiniPermohonan(Request $request)
    {
        return PermohonanSemula::simpanDeraf(Auth::user()->no_kp, function (Smoku $pelajar) use ($request) {
            $semasa = PermohonanSemula::terkini($pelajar->id);
            abort_unless($semasa, 403);
            $rekod = Permohonan::lockForUpdate()->findOrFail($semasa->id);
            abort_unless(in_array((int) $rekod->status, [1, 5], true), 403);
            $this->kemaskiniButiranPermohonan($request, $pelajar, $rekod);
        });
    }

    private function kemaskiniButiranPermohonan(Request $request, Smoku $smoku_id, Permohonan $rekod): void
    {
        $this->upsertButiranPelajar($request, $smoku_id->id);

        Waris::where('smoku_id' ,$smoku_id->id)
        ->update([

            'nama_waris' => $request->nama_waris,
            'no_kp_waris' => $request->no_kp_waris,
            'no_pasport_waris' => $request->no_pasport_waris,
            'hubungan_waris' => $request->hubungan_waris,
            'hubungan_lain_waris' => $request->hubungan_lain_waris,
            'tel_bimbit_waris' => $request->tel_bimbit_waris,
            'alamat_waris' => $request->alamat_waris,
            'alamat_negeri_waris' => $request->alamat_negeri_waris,
            'alamat_bandar_waris' => $request->alamat_bandar_waris,
            'alamat_poskod_waris' => $request->alamat_poskod_waris,
            'pekerjaan_waris' => $request->pekerjaan_waris,
            'pendapatan_waris' => $request->pendapatan_waris,

        ]);

        Akademik::where('smoku_id' ,$smoku_id->id)->where('status' ,1)
        ->update([

            'id_institusi' => $request->id_institusi,
            'peringkat_pengajian' => $request->peringkat_pengajian,
            'nama_kursus' => $request->nama_kursus,
            'mod' => $request->mod,
            'tempoh_pengajian' => $request->tempoh_pengajian,
            'bil_bulan_per_sem' => $request->bil_bulan_per_sem,
            'sesi' => $request->sesi,
            'no_pendaftaran_pelajar' => $request->no_pendaftaran_pelajar,
            'tarikh_mula' => $request->tarikh_mula,
            'tarikh_tamat' => $request->tarikh_tamat,
            'sem_semasa' => $request->sem_semasa,
            'sumber_biaya' => $request->sumber_biaya,
            'sumber_lain' => $request->sumber_lain,
            'nama_penaja' => $request->nama_penaja,
            'penaja_lain' => $request->penaja_lain,
            'status' => '1',

        ]);

        $rekod->update([

            'yuran' => $request->yuran,
            'amaun_yuran' => number_format($request->amaun_yuran, 2, '.', ''),
            'wang_saku' => $request->wang_saku,
            'amaun_wang_saku' => number_format($request->amaun_wang_saku, 2, '.', ''),
            'perakuan' => $request->perakuan,
           
        ]);
    }

    public function sejarahPermohonan()
    {
        $smoku_id = Smoku::where('no_kp', Auth::user()->no_kp)->first();
        $program = Permohonan::orderBy('id', 'desc')
            ->where('smoku_id', $smoku_id->id)
            ->first();

        $permohonan = Permohonan::orderBy('id', 'desc')
            ->where('smoku_id', $smoku_id->id)
            ->get();
        if ($program) {
            $catatan = Saringan::orderBy('id', 'desc')
            ->where('permohonan_id', $program->id)
            ->first();
        } else {
            $catatan = '';
        }


        $akademik = Akademik::where('smoku_id', $smoku_id->id)->where('status', 1)->first();
        $institusi = InfoIpt::where('id_institusi', $akademik->id_institusi)->first();    

        if ($permohonan) {
            return view('permohonan.pelajar.sejarah_permohonan', compact('permohonan','institusi','program','catatan'));
        } else {
            return redirect()->route('pelajar.dashboard')->with('permohonan', 'Tiada permohonan lama.');
        }
    }

    public function batalPermohonan($id)
    {
        PermohonanSemula::batalPermohonan($id);

        return redirect()->route('pelajar.dashboard')->with('permohonan', 'Permohonan telah dibatalkan.');      
    }

    public function deletePermohonan($id)
    {
        
        $derafId = DB::transaction(function () use ($id) {
            Smoku::where('no_kp', Auth::user()->no_kp)->whereKey($id)->lockForUpdate()->firstOrFail();
            $deraf = PermohonanSemula::terkini($id);
            PermohonanSemula::padamDeraf($id);
            return $deraf->id;
        });
        Storage::disk('local')->deleteDirectory("deraf-permohonan/$derafId");

        return redirect()->route('pelajar.sejarah.permohonan');
        
    }

    public function kemaskiniKeputusan()
    {
        $smoku_id = Smoku::where('no_kp', Auth::user()->no_kp)->first();
        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', $smoku_id->id)->first();
        $akademik = Akademik::with(['infoipt', 'peringkat'])
            ->where('smoku_id', $smoku_id->id)
            ->where('smoku_akademik.status', 1)
            ->first();
        
        $bilSem = ($akademik->bil_bulan_per_sem == 6) ? 2 : 3;
        $totalSemesters = $akademik->tempoh_pengajian * $bilSem;
        $currentDate = Carbon::now();

        $tarikhMula = Carbon::parse($akademik->tarikh_mula);
        $tarikhTamat = Carbon::parse($akademik->tarikh_tamat);

        $bulanMula  = $tarikhMula->format('n');
        $isSpecialStart = in_array($bulanMula, [1, 2, 3, 4, 5, 6]);

        // Initialize tahun sesi
        $tahunSesi = $isSpecialStart ? $tarikhMula->year - 1 : $tarikhMula->year;
        $sesiMula = $tahunSesi . '/' . ($tahunSesi + 1);

        // echo 'tahunSesi: ' . $tahunSesi . ', SesiMula: ' . $sesiMula .  '<br>';

        // Define semester pattern
        if (in_array($bulanMula, [1, 2, 3, 4, 5, 6])) {
            if ($akademik->bil_bulan_per_sem == 6) {
                $pattern = [1, 2];
            } elseif ($akademik->bil_bulan_per_sem == 4) {
                $pattern = [2, 3];
            } else {
                $pattern = [$bilSem];
            }
        } else {
            $pattern = [$bilSem];
        }
        
        $patternIndex = 0;
        $currentPattern = $pattern[$patternIndex];
        $semInCurrentSesi = 0;

        $tarikhNextSem = clone $tarikhMula;
        $nextSemesterDates = [];
        $semCounter = 0;
        $semSemasa = 1;

        // Build all semesters
        while ($tarikhNextSem < $tarikhTamat) {
            $bulanMasuk = $tarikhNextSem->month;
            //     // 10092025 - tak kira semester dah. kira sesi 1 dan sesi 2 
            //     // sesi 1 untuk kemasukan bulan julai sehingga disember
            //     // sesi 2 untuk kemasukan bulan januari sehingga jun
            $sesi_bulan = in_array($bulanMasuk, [7,8,9,10,11,12]) ? 1 : 2;

            $nextSemesterDates[] = [
                'date'       => $tarikhNextSem->format('F Y'),
                'semester'   => $semSemasa,
                'sesi'       => $sesiMula,    // tahun akademik
                'sesi_bulan' => $sesi_bulan,  // sesi 1 atau 2
            ];

            $semSemasa++;
            $semCounter++;
            $semInCurrentSesi++;

            $tarikhNextSem->add(new DateInterval("P{$akademik->bil_bulan_per_sem}M"));

            if ($isSpecialStart) {
                if ($semInCurrentSesi >= $currentPattern) {
                    $semInCurrentSesi = 0;
                    $tahunSesi++;
                    $sesiMula = $tahunSesi . '/' . ($tahunSesi + 1);

                    if ($patternIndex < count($pattern) - 1) {
                        $patternIndex++;
                    }
                    $currentPattern = $pattern[$patternIndex] ?? $pattern[count($pattern) - 1];
                }
            } else {
                if ($semCounter % $bilSem == 0) {
                    $tahunSesi++;
                    $sesiMula = $tahunSesi . '/' . ($tahunSesi + 1);
                }
            }
        }

        // Vars to store current/previous
        $currentSesi = null;
        $previousSesi = null;
        $semSemasa = null;
        $sesiSemasa = null;
        

        // Find current semester/session
        foreach ($nextSemesterDates as $key => $data) {
            $dateOfSemester = Carbon::parse($data['date']);

            // echo 'Date: ' . $data['date'] . ', Semester: ' . $data['semester'] . ', Tahun: ' . $data['sesi'] . ', Sesi: ' . $data['sesi_bulan'] . '<br>';

            $nextSemesterStartDate = isset($nextSemesterDates[$key + 1]) 
                ? Carbon::parse($nextSemesterDates[$key + 1]['date']) 
                : null;

            $semesterEndDate = $nextSemesterStartDate 
                ? $nextSemesterStartDate->subSecond() 
                : ($tarikhTamat ? $tarikhTamat->endOfDay()->subSecond() : $dateOfSemester->endOfDay()->subSecond());

            if ($currentDate->between($dateOfSemester->startOfDay(), $semesterEndDate)) {
                $currentSesi = $data['sesi'];        // tahun akademik (eg. 2025/2026)
                $sesiSemasa  = $data['sesi_bulan'];  // sesi 1 atau 2
                $semSemasa   = $data['semester'];
                $semLepas    = $data['semester'] - 1;

                $sesiLepas = isset($nextSemesterDates[$key - 1]) 
                    ? $nextSemesterDates[$key - 1]['sesi_bulan'] 
                    : 'Tiada';
                $previousSesi = isset($nextSemesterDates[$key - 1]) 
                    ? $nextSemesterDates[$key - 1]['sesi'] 
                    : $data['sesi'];    
            }
        }

        $sesiLepas = $sesiLepas ?? null;

        // Example debug output
        // echo '<br>';
        // echo 'Tahun Lepas: ' . $previousSesi . '<br>';
        // echo 'Tahun Semasa: ' . $currentSesi . '<br>';
        // echo 'Sesi Lepas: ' . $sesiLepas . '<br>';
        // echo 'Sesi Semasa: ' . $sesiSemasa . '<br>';
        // echo 'Semester Semasa: ' . $semSemasa . '<br>';
        // dd('sini');


        if ($permohonan) 
        {
            $peperiksaan = Peperiksaan::where('permohonan_id', $permohonan->id)->get();
            $result = Peperiksaan::where('permohonan_id', $permohonan->id)
									->where('sesi', $previousSesi)
                                    ->where('semester', $sesiLepas)
									->first();
     
            return view('tuntutan.pelajar.kemaskini_keputusan_peperiksaan', compact('peperiksaan','smoku_id','permohonan','previousSesi','sesiLepas','result','akademik'));
        } 
        else {
            return redirect()->route('pelajar.dashboard')->with('permohonan', 'Sila hantar permohonan terlebih dahulu.');
        }

    }

    public function save(Request $request)
    {   
        $request->validate([
            'kepPeperiksaan' => 'required|array',
            'kepPeperiksaan.*' => DokumenUpload::rules('file|mimes:pdf,jpg,jpeg,png'),
        ]);

        $smoku_id = Smoku::where('no_kp',Auth::user()->no_kp)->first();
        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', '=', $smoku_id->id)->first();
        $emailmain = "bkoku@mohe.gov.my";

        $kepPeperiksaan=$request->kepPeperiksaan;

        foreach($kepPeperiksaan as $kepPeperiksaan) {
        
            $extension = strtolower($kepPeperiksaan->getClientOriginalExtension());
            $uniqueFilename = Str::uuid()->toString() . '.' . $extension;
            $kepPeperiksaan->move('assets/dokumen/peperiksaan',$uniqueFilename);

            $cgpa = $request->cgpa;
            if($cgpa >= 0.0 && $cgpa < 2.0){
                $pengesahan = 1;
                $catatan = "Pelajar telah menghantar keputusan peperiksaan semester lepas. Keputusan tersebut perlu pengesahan daripada Sekretariat KPT sebelum tuntutan dapat dikemukakan.";
                if (empty($invalidEmails)) 
                {            
                    // Mail::to($emailmain)->cc($smoku_id->email)->send(new PengesahanCGPA($catatan)); 
                    Mail::to($smoku_id->email)->send(new PengesahanCGPA($catatan)); 

                } 
                else 
                {
                    foreach ($invalidEmails as $invalidEmail) {
                        Log::error('Invalid email address: ' . $invalidEmail);
                    }
                }
            }else{
                $pengesahan = null;
            }
            
            $data=new peperiksaan();
            $data->permohonan_id=$permohonan->id;
            $data->sesi=$request->sesi;
            $data->semester=$request->semester;
            $data->cgpa=$request->cgpa;
            $data->pengesahan_rendah=$pengesahan;
            $data->kepPeperiksaan=$uniqueFilename;
            $data->save();
        }    

        return redirect()->route('kemaskini.keputusan')->with('success', 'Keputusan peperiksaan telah di simpan.');
    }

    public function deleteKeputusanPeperiksaan($id)
    {
        $keputusan_peperiksaan = Peperiksaan::where('id', $id)->first();

        if ($keputusan_peperiksaan) 
        {
            DB::table('permohonan_peperiksaan')->where('id',$keputusan_peperiksaan->id)->delete();
        } 
        
        return back();
    }

}


