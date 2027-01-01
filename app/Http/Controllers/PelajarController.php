<?php

namespace App\Http\Controllers;

use App\Rules\DokumenUpload;

use App\Models\Agama;
use App\Models\Akademik;
use App\Models\Bandar;
use App\Models\BkDokumen;
use App\Models\ButiranPelajar;
use App\Models\Dokumen;
use App\Models\Dun;
use App\Models\Hubungan;
use App\Models\InfoIpt;
use App\Models\KelasPenganugerahan;
use App\Models\Keturunan;
use App\Models\Kursus;
use App\Models\LanjutPengajian;
use App\Models\MaklumatKementerian;
use App\Models\Mod;
use App\Models\Negeri;
use App\Models\Parlimen;
use App\Models\Penaja;
use App\Models\PeringkatPengajian;
use App\Models\Permohonan;
use App\Models\Saringan;
use App\Models\SejarahPermohonan;
use App\Models\Smoku;
use App\Models\SumberBiaya;
use App\Models\SuratTawaran;
use App\Models\TarikhIklan;
use App\Models\TamatPengajian;
use App\Models\TangguhPengajian;
use App\Models\Tuntutan;
use App\Models\User;
use App\Models\Waris;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PelajarController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $smoku_id = Smoku::where('no_kp', $user->no_kp)->firstOrFail();
        $akademik = Akademik::join('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'smoku_akademik.id_institusi')
            ->where('smoku_id', $smoku_id->id)
            ->where('smoku_akademik.status', 1)
            ->first();

        // Nombor rujukan boleh berulang selepas pelajar memohon semula.
        $rekod = Permohonan::where('smoku_id', $smoku_id->id)
            ->whereRaw("SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan, '/', 2), '/', -1) = ?",
                [$akademik?->peringkat_pengajian])
            ->latest('id')
            ->get(['id', 'status', 'no_rujukan_permohonan']);
        $permohonan_id = $rekod->first();

        $permohonan = SejarahPermohonan::join('bk_status', 'bk_status.kod_status', '=', 'sejarah_permohonan.status')
            ->where('sejarah_permohonan.smoku_id', $smoku_id->id)
            ->whereIn('permohonan_id', $rekod->modelKeys())
            ->where('bk_status.status', '!=', 'DISOKONG')
            ->orderByDesc('permohonan_id')
            ->orderByDesc('sejarah_permohonan.created_at')
            ->orderByDesc('sejarah_permohonan.id')
            ->get(['permohonan_id', 'sejarah_permohonan.created_at', 'sejarah_permohonan.status as kod_status', 'bk_status.status'])
            ->groupBy('permohonan_id');

        $tuntutan = Tuntutan::join('sejarah_tuntutan', 'sejarah_tuntutan.tuntutan_id', '=', 'tuntutan.id')
            ->join('bk_status', 'bk_status.kod_status', '=', 'sejarah_tuntutan.status')
            ->where('tuntutan.smoku_id', $smoku_id->id)
            ->whereIn('tuntutan.permohonan_id', $rekod->modelKeys())
            ->where('bk_status.status', '!=', 'DISOKONG')
            ->orderByDesc('tuntutan.id')
            ->orderByDesc('sejarah_tuntutan.created_at')
            ->orderByDesc('sejarah_tuntutan.id')
            ->get([
                'tuntutan.id', 'tuntutan.permohonan_id', 'tuntutan.no_rujukan_tuntutan',
                'tuntutan.sesi', 'tuntutan.semester', 'tuntutan.status as status_semasa',
                'sejarah_tuntutan.created_at', 'sejarah_tuntutan.status as kod_status', 'bk_status.status',
            ])
            ->groupBy('id');

        $sebabDikembalikan = null;
        if ((int) $permohonan_id?->status === 5) {
            $catatan = Saringan::where('permohonan_id', $permohonan_id->id)
                ->latest('id')
                ->first(['catatan_profil_diri', 'catatan_akademik', 'catatan_salinan_dokumen']);

            $sebabDikembalikan = collect([
                $catatan?->catatan_profil_diri,
                $catatan?->catatan_akademik,
                $catatan?->catatan_salinan_dokumen,
            ])->flatMap(fn ($teks) => explode(',', (string) $teks))
                ->map(fn ($sebab) => trim($sebab))
                ->reject(fn ($sebab) => $sebab === '')
                ->values();
        }

        $rekod = $rekod->keyBy('id');

        if($akademik)
        {
            $currentDate = Carbon::now();
            $tarikhMula = Carbon::parse($akademik->tarikh_mula);
            $tarikhTamat = Carbon::parse($akademik->tarikh_tamat);

            $tamat_pengajian = null;
            $lanjut_pengajian = null;
            $tangguh_pengajian = null;

            if ($permohonan_id) {
                $tamat_pengajian = TamatPengajian::where('smoku_id', $smoku_id->id)->where('permohonan_id', $permohonan_id->id)->first();
                $lanjut_pengajian = LanjutPengajian::where('smoku_id', $smoku_id->id)->where('permohonan_id', $permohonan_id->id)->first();
                $tangguh_pengajian = TangguhPengajian::where('smoku_id', $smoku_id->id)->where('permohonan_id', $permohonan_id->id)->first();
            }

            if ($currentDate->greaterThan($tarikhTamat) && (!$tamat_pengajian && !$lanjut_pengajian && !$tangguh_pengajian)) {
                echo "<script>
                    alert('Tempoh pengajian telah tamat. Sila Lapor Tamat Pengajian.');
                    window.location.href = '" . route('tamat.pengajian') . "';
                </script>";
            }
        }

        return view('dashboard.pelajar.dashboard', compact('user', 'rekod', 'permohonan', 'akademik', 'tuntutan', 'sebabDikembalikan'));
    }

    public function tamatPengajian()
    {   
        $user = Auth::user();
        $smoku = Smoku::where('no_kp', $user->no_kp)->first();
        $tamat_pengajian = TamatPengajian::where('smoku_id', $smoku->id)->first();
        $maklumat_kerja = ButiranPelajar::where('smoku_id', $smoku->id)->first();

        $kelas = KelasPenganugerahan::all()->sortBy('id');

        $ipt = InfoIpt::orderby("nama_institusi","asc")
            //  ->where('jenis_institusi','=','IPTS')
             ->get();
       
        // Initialize variables to hold uploaded file information
        $uploadedSijilTamat = [];
        $uploadedTranskrip = [];
        $cgpa = '';
        $kelas_p = '';
        $perakuan = '';
        $jenis_laporan = '';
        $status_pekerjaan = '';
        $sektor = '';
        $pekerjaan = '';
        $pendapatan = '';
        $uploadedTawaran = [];
        $institusi = '';
        $peringkat = '';
        $kursus = '';

        // Check if $tamat_pengajian is not null and has uploaded files
        if ($tamat_pengajian) {
            if ($tamat_pengajian->jenis_laporan) {
                $jenis_laporan = $tamat_pengajian->jenis_laporan;
            }

            if ($tamat_pengajian->sijil_tamat) {
                $uploadedSijilTamat = is_array($tamat_pengajian->sijil_tamat) ? $tamat_pengajian->sijil_tamat : [$tamat_pengajian->sijil_tamat];
            }

            if ($tamat_pengajian->transkrip) {
                $uploadedTranskrip = is_array($tamat_pengajian->transkrip) ? $tamat_pengajian->transkrip : [$tamat_pengajian->transkrip];
            }

            if($tamat_pengajian->cgpa){
                $cgpa = $tamat_pengajian->cgpa;
            }

            if($tamat_pengajian->kelas){
                $kelas_p = $tamat_pengajian->kelas;
            }

            if($tamat_pengajian->perakuan){
                $perakuan = $tamat_pengajian->perakuan;
            }
        }
        // Check if $maklumat_kerja is not null
        if ($maklumat_kerja) {
           

            if ($maklumat_kerja->status_pekerjaan) {
                $status_pekerjaan = $maklumat_kerja->status_pekerjaan ? $maklumat_kerja->status_pekerjaan : [$maklumat_kerja->status_pekerjaan];
            }

            if ($maklumat_kerja->sektor) {
                $sektor = $maklumat_kerja->sektor ? $maklumat_kerja->sektor : [$maklumat_kerja->sektor];
            }
            
            if ($maklumat_kerja->pekerjaan) {
                $pekerjaan = $maklumat_kerja->pekerjaan ? $maklumat_kerja->pekerjaan : [$maklumat_kerja->pekerjaan];
            }

            if($maklumat_kerja->pendapatan){
                $pendapatan = $maklumat_kerja->pendapatan ? $maklumat_kerja->pendapatan : [$maklumat_kerja->pendapatan];
            }
        }
        // Check if $pengajian_baharu is not null and has uploaded files
        if ($tamat_pengajian) {
            if ($tamat_pengajian->tawaran) {
                $uploadedTawaran = is_array($tamat_pengajian->tawaran) ? $tamat_pengajian->tawaran : [$tamat_pengajian->tawaran];
            }

            if($tamat_pengajian->institusi){
                $institusi = $tamat_pengajian->id_institusi;
            }

            if($tamat_pengajian->peringkat){
                $peringkat = $tamat_pengajian->peringkat_pengajian;
            }

            if($tamat_pengajian->kursus){
                $kursus = $tamat_pengajian->nama_kursus;
            }
        }

        // dd($pekerjaan);

           

        return view('kemaskini.pelajar.lapor_tamat_pengajian', compact('uploadedSijilTamat', 'uploadedTranskrip', 'cgpa', 'kelas_p', 'perakuan', 'jenis_laporan', 'status_pekerjaan', 'sektor', 'pekerjaan', 'pendapatan', 'kelas', 'uploadedTawaran', 'ipt', 'tamat_pengajian'));
    }

    public function hantarTamatPengajian(Request $request)
    {
        $user = Auth::user();
        $smoku = Smoku::where('no_kp', $user->no_kp)->first();
        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', $smoku->id)->first();
        $akademik = Akademik::orderBy('id', 'desc')->where('smoku_id', $smoku->id)->first();

        // Find or create a TamatPengajian record
        $tamatPengajian = TamatPengajian::firstOrNew([
            'smoku_id' => $smoku->id,
            'permohonan_id' => $permohonan->id,
        ]);

        $jenisLaporan = $request->input('jenis_laporan');
        $rules = [
            'jenis_laporan' => 'required|in:TAMAT,BERHENTI',
            'perakuan' => 'required',
            'tawaran.*' => DokumenUpload::rules('nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'),
        ];

        $adaMaklumatPengajianBaharu = filled($request->id_institusi)
            || filled($request->peringkat_pengajian)
            || filled($request->nama_kursus);

        if ($adaMaklumatPengajianBaharu && !$tamatPengajian->tawaran) {
            $rules['tawaran'] = 'required|array';
            $rules['tawaran.*'] = DokumenUpload::rules('required|file|mimes:pdf,jpg,jpeg,png|max:2048');
        }

        if ($jenisLaporan === 'TAMAT') {
            $rules['sijilTamat'] = $tamatPengajian->sijil_tamat ? 'nullable|array' : 'required|array';
            $rules['sijilTamat.*'] = DokumenUpload::rules('file|mimes:pdf,jpg,jpeg,png|max:2048');
            $rules['transkrip'] = $tamatPengajian->transkrip ? 'nullable|array' : 'required|array';
            $rules['transkrip.*'] = DokumenUpload::rules('file|mimes:pdf,jpg,jpeg,png|max:2048');
            $rules['cgpa'] = 'required|numeric|min:0|max:4';
            $rules['kelas'] = 'required';
        } else {
            $rules['sijilTamat.*'] = DokumenUpload::rules('nullable|file|mimes:pdf,jpg,jpeg,png|max:2048');
            $rules['transkrip.*'] = DokumenUpload::rules('nullable|file|mimes:pdf,jpg,jpeg,png|max:2048');
            $rules['cgpa'] = 'nullable|numeric|min:0|max:4';
            $rules['kelas'] = 'nullable';
        }

        $request->validate($rules, [
            'tawaran.required' => 'Sila muat naik salinan surat tawaran pengajian.',
            'tawaran.*.required' => 'Sila muat naik salinan surat tawaran pengajian.',
        ]);

        $uploadedSijilTamat = [];
        $uploadedTranskrip = [];
        $uploadedTawaran = [];

        $sijilTamat = $request->file('sijilTamat');
        $transkrip = $request->file('transkrip');
        $tawaran = $request->file('tawaran');

        $cgpa = $jenisLaporan === 'TAMAT' ? $request->cgpa : null;
        $kelas = $jenisLaporan === 'TAMAT' ? $request->kelas : null;
        $perakuan = $request->perakuan;
        // Handle sijil tamat & transkrip
        if ($sijilTamat && $transkrip) {
            foreach ($sijilTamat as $key => $sijil) {
                $extension = strtolower($sijil->getClientOriginalExtension());
                $filenameSijil = Str::uuid()->toString() . '.' . $extension;
                $sijil->move('assets/dokumen/sijil_tamat', $filenameSijil);
                $uploadedSijilTamat[] = $filenameSijil;

                $transkripExtension = strtolower($transkrip[$key]->getClientOriginalExtension());
                $filenameTranskrip = Str::uuid()->toString() . '.' . $transkripExtension;
                $transkrip[$key]->move('assets/dokumen/salinan_transkrip', $filenameTranskrip);
                $uploadedTranskrip[] = $filenameTranskrip;

                // Store only last file if multiple uploaded
                $tamatPengajian->sijil_tamat = $filenameSijil;
                $tamatPengajian->transkrip = $filenameTranskrip;
            }
        }

        // Handle tawaran
        if ($tawaran) {
            foreach ($tawaran as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
                $filenameTawaran = Str::uuid()->toString() . '.' . $extension;
                $file->move('assets/dokumen/permohonan', $filenameTawaran);
                $uploadedTawaran[] = $filenameTawaran;

                // Store only last file if multiple uploaded
                $tamatPengajian->tawaran = $filenameTawaran;
            }

        }

        // Save academic info
        $tamatPengajian->jenis_laporan = $jenisLaporan;
        $tamatPengajian->cgpa = $cgpa;
        $tamatPengajian->kelas = $kelas;
        // Save new permohonan info
        $tamatPengajian->institusi = $request->id_institusi;
        $tamatPengajian->peringkat = $request->peringkat_pengajian;
        $tamatPengajian->kursus = $request->nama_kursus;

        if ($tamatPengajian->peringkat_baharu === 'TIDAK LULUS'
            && $tamatPengajian->isDirty(['institusi', 'peringkat', 'kursus', 'tawaran'])) {
            $tamatPengajian->peringkat_baharu = null;
        }

        $tamatPengajian->institusi_lama = $akademik->id_institusi; //simpan maklumat lama
        $tamatPengajian->peringkat_lama = $akademik->peringkat_pengajian;
        $tamatPengajian->kursus_lama = $akademik->nama_kursus;
        $tamatPengajian->perakuan = $perakuan;
        $tamatPengajian->save();

        // Update employment info
        $status_pekerjaan = $request->status_pekerjaan;
        $sektor = $status_pekerjaan === 'TIDAK BEKERJA' ? null : $request->sektor;
        $pekerjaan = $status_pekerjaan === 'TIDAK BEKERJA' ? null : strtoupper($request->pekerjaan);
        $pendapatan = $status_pekerjaan === 'TIDAK BEKERJA' ? null : $request->pendapatan;

        ButiranPelajar::where('smoku_id', $smoku->id)->update([
            'status_pekerjaan' => $status_pekerjaan,
            'sektor'           => $sektor,
            'pekerjaan'        => $pekerjaan,
            'pendapatan'       => $pendapatan,
        ]);

        // Store uploaded filenames in session
        session()->put('uploadedSijilTamat', $uploadedSijilTamat);
        session()->put('uploadedTranskrip', $uploadedTranskrip);
        session()->put('uploadedTawaran', $uploadedTawaran);
        session()->put('perakuan', $perakuan);

        return redirect()->route('tamat.pengajian')->with('success', 'Maklumat laporan pengajian telah berjaya dihantar.');
    }


    public function tangguhPengajian()
    {   
        $user = Auth::user();
        $smoku = Smoku::where('no_kp', $user->no_kp)->first();
        $permohonan = Permohonan::where('smoku_id', $smoku->id)->first();

        return view('kemaskini.pelajar.tangguh_pengajian',compact('permohonan'));
    }

    public function hantarTangguhPengajian(Request $request)
    {
        $user = Auth::user();
        $smoku = Smoku::where('no_kp', $user->no_kp)->first();
        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', $smoku->id)->first();

        if (!$smoku || !$permohonan) {
            return redirect()->route('tamat.pengajian')->with('error', 'Permohonan tidak ditemui.');
        }

        $docRules = DokumenUpload::rules('nullable|file|mimes:pdf,jpg,jpeg,png');
        $request->validate([
            'suratTangguh' => 'sometimes|array',
            'suratTangguh.*' => $docRules,
            'sokongan' => 'sometimes|array',
            'sokongan.*' => $docRules,
        ]);

        $suratTangguh = $request->file('suratTangguh');
        $sokongan = $request->file('sokongan');
        $uploadedsuratTangguh = [];
        $uploadedSokongan = [];

        // Check if a record already exists
        $existingRecord = TangguhPengajian::where('smoku_id', $smoku->id)
            ->where('permohonan_id', $permohonan->id)
            ->first();

        if ($suratTangguh && $sokongan) {
            foreach ($suratTangguh as $key => $surat) {
                $suratExtension = strtolower($surat->getClientOriginalExtension());
                $uniqueFilenameSurat = Str::uuid()->toString() . '.' . $suratExtension;
                $surat->move('assets/dokumen/surat_tangguh_lanjut', $uniqueFilenameSurat);
                $uploadedsuratTangguh[] = $uniqueFilenameSurat;

                $sokonganExtension = strtolower($sokongan[$key]->getClientOriginalExtension());
                $uniqueFilenameSokongan = Str::uuid()->toString() . '.' . $sokonganExtension;
                $sokongan[$key]->move('assets/dokumen/surat_tangguh_lanjut', $uniqueFilenameSokongan);
                $uploadedSokongan[] = $uniqueFilenameSokongan;

                if ($existingRecord) {
                    // Update the existing record with the new file names
                    $existingRecord->surat_tangguh = $uniqueFilenameSurat;
                    $existingRecord->dokumen_sokongan = $uniqueFilenameSokongan;
                    $existingRecord->perakuan = $request->perakuan;
                    $existingRecord->save();
                } else {
                    // Create a new record
                    $tamatPengajian = new TangguhPengajian();
                    $tamatPengajian->smoku_id = $smoku->id;
                    $tamatPengajian->permohonan_id = $permohonan->id;
                    $tamatPengajian->surat_tangguh = $uniqueFilenameSurat;
                    $tamatPengajian->dokumen_sokongan = $uniqueFilenameSokongan;
                    $tamatPengajian->perakuan = $request->perakuan;
                    $tamatPengajian->save();
                }
            }
        }

        // Store the uploaded file names or URLs in the session
        session()->put('uploadedsuratTangguh', $uploadedsuratTangguh);
        session()->put('uploadedSokongan', $uploadedSokongan);
        session()->put('perakuan', $request->input('perakuan'));

        return redirect()->route('tangguh.pengajian')->with('success', 'Dokumen penangguhan pengajian telah dihantar.');
    }

    public function lanjutPengajian()
    {   
        $user = Auth::user();
        $smoku = Smoku::where('no_kp', $user->no_kp)->first();
        $permohonan = Permohonan::where('smoku_id', $smoku->id)->first();

        return view('kemaskini.pelajar.lanjut_pengajian',compact('permohonan'));
    }

    public function hantarLanjutPengajian(Request $request)
    {
        $user = Auth::user();
        $smoku = Smoku::where('no_kp', $user->no_kp)->first();
        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', $smoku->id)->first();

        if (!$smoku || !$permohonan) {
            return redirect()->route('lanjut.pengajian')->with('error', 'Permohonan tidak ditemui.');
        }

        $docRules = DokumenUpload::rules('nullable|file|mimes:pdf,jpg,jpeg,png');
        $request->validate([
            'suratLanjut' => 'sometimes|array',
            'suratLanjut.*' => $docRules,
            'jadual' => 'sometimes|array',
            'jadual.*' => $docRules,
            'sokongan' => 'sometimes|array',
            'sokongan.*' => $docRules,
        ]);

        $suratLanjut = $request->file('suratLanjut');
        $jadual = $request->file('jadual');
        $sokongan = $request->file('sokongan');
        $uploadedSuratLanjut = [];
        $uploadedJadual = [];
        $uploadedSokongan = [];

        // Check if a record already exists
        $existingRecord = LanjutPengajian::where('smoku_id', $smoku->id)
            ->where('permohonan_id', $permohonan->id)
            ->first();

        if ($suratLanjut && $jadual && $sokongan) {
            foreach ($suratLanjut as $key => $surat) {
                $suratExtension = strtolower($surat->getClientOriginalExtension());
                $uniqueFilenameSurat = Str::uuid()->toString() . '.' . $suratExtension;
                $surat->move('assets/dokumen/surat_tangguh_lanjut', $uniqueFilenameSurat);
                $uploadedSuratLanjut[] = $uniqueFilenameSurat;

                $jadualExtension = strtolower($jadual[$key]->getClientOriginalExtension());
                $uniqueFilenameJadual = Str::uuid()->toString() . '.' . $jadualExtension;
                $jadual[$key]->move('assets/dokumen/surat_tangguh_lanjut', $uniqueFilenameJadual);
                $uploadedJadual[] = $uniqueFilenameJadual;

                $sokonganExtension = strtolower($sokongan[$key]->getClientOriginalExtension());
                $uniqueFilenameSokongan = Str::uuid()->toString() . '.' . $sokonganExtension;
                $sokongan[$key]->move('assets/dokumen/surat_tangguh_lanjut', $uniqueFilenameSokongan);
                $uploadedSokongan[] = $uniqueFilenameSokongan;

                if ($existingRecord) {
                    // Update the existing record with the new file names
                    $existingRecord->surat_lanjut = $uniqueFilenameSurat;
                    $existingRecord->jadual = $uniqueFilenameJadual;
                    $existingRecord->dokumen_sokongan = $uniqueFilenameSokongan;
                    $existingRecord->perakuan = $request->perakuan;
                    $existingRecord->save();
                } else {
                    // Create a new record
                    $tamatPengajian = new LanjutPengajian();
                    $tamatPengajian->smoku_id = $smoku->id;
                    $tamatPengajian->permohonan_id = $permohonan->id;
                    $tamatPengajian->surat_lanjut = $uniqueFilenameSurat;
                    $tamatPengajian->jadual = $uniqueFilenameJadual;
                    $tamatPengajian->dokumen_sokongan = $uniqueFilenameSokongan;
                    $tamatPengajian->perakuan = $request->perakuan;
                    $tamatPengajian->save();
                }
            }
        }

        // Store the uploaded file names or URLs in the session
        session()->put('uploadedSuratLanjut', $uploadedSuratLanjut);
        session()->put('uploadedJadual', $uploadedJadual);
        session()->put('uploadedSokongan', $uploadedSokongan);
        session()->put('perakuan', $request->input('perakuan'));

        return redirect()->route('lanjut.pengajian')->with('success', 'Dokumen pelanjutan pengajian telah dihantar.');
    }

    public static function rekodProfilPelajar(): ?array
    {
        $user = Auth::user();
        if (!$user || (int) $user->tahap !== 1) {
            return null;
        }

        $akademik = Akademik::whereIn('smoku_id', Smoku::select('id')->where('no_kp', $user->no_kp))
            ->where('status', 1)->first();

        if (!$akademik || blank($akademik->peringkat_pengajian)
            || ($akademik->tarikh_tamat && Carbon::parse($akademik->tarikh_tamat)->isPast())) {
            return null;
        }

        // Semak status selepas memilih permohonan terkini supaya draf tidak dilangkau.
        $permohonan = Permohonan::where('smoku_id', $akademik->smoku_id)
            ->whereRaw("SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan, '/', 2), '/', -1) = ?", [
                $akademik->peringkat_pengajian,
            ])
            ->latest('id')->first();

        return $permohonan && $permohonan->status >= 2 ? [$akademik, $permohonan] : null;
    }

    public function profilPelajar()
    {   
        $rekod = self::rekodProfilPelajar();
        abort_unless($rekod, 403);
        [$akademik, $permohonan] = $rekod;

        $smoku = Smoku::leftJoin('bk_jenis_oku','bk_jenis_oku.kod_oku','=','smoku.kategori')
            ->leftJoin('bk_jantina','bk_jantina.kod_jantina','=','smoku.jantina')
            ->leftJoin('bk_keturunan', 'bk_keturunan.kod_keturunan', '=', 'smoku.keturunan')
            ->where('no_kp', Auth::user()->no_kp)
            ->first(['smoku.*','smoku.id as smoku_id','bk_jenis_oku.*','bk_jantina.*','bk_keturunan.*']);
        $butiranPelajar = ButiranPelajar::where('smoku_id', $smoku->smoku_id)->first();
        
        $negeri = Negeri::all()->sortBy('id');
        $bandar = Bandar::orderBy('id')->get(['id', 'bandar']);
        $keturunan = Keturunan::all()->sortBy('id');
        $agama = Agama::all()->sortBy('id');
        $dun = Dun::orderBy('id')->get(['id', 'kod_dun', 'dun']);

        $waris = Waris::where('smoku_id', $smoku->smoku_id)->first();
        $hubungan = Hubungan::all()->sortBy('kod_hubungan');

        $institusi = InfoIpt::orderby("nama_institusi","asc")->select('id_institusi','nama_institusi','jenis_institusi')->get();
        $jenisInstitusi = $institusi->firstWhere('id_institusi', $akademik->id_institusi)?->jenis_institusi;

        $peringkat = PeringkatPengajian::all()->sortBy('kod_peringkat');
        $mod = Mod::all()->sortBy('kod_mod');
        $biaya = SumberBiaya::all()->sortBy('id');
        $penaja = Penaja::orderby("penaja","asc")->get();

        $dokumen = Dokumen::where('permohonan_id', $permohonan->id)->get();
        $senaraiDokumen = BkDokumen::where('status', 1)->orderBy('susunan')->orderBy('kod_dokumen')->get();
        $bolehKemaskiniProfil = !$this->profilDikunciSemasaTajaan($akademik, $permohonan);

        $bolehSimpan = $bolehKemaskiniProfil && in_array($permohonan->status, [1, 2, 5, 6, 7, 8]);

        return view('kemaskini.pelajar.profil_pelajar',compact('smoku','butiranPelajar','negeri','keturunan','agama','bandar','dun','waris','hubungan','akademik','institusi','peringkat','mod','biaya','penaja','jenisInstitusi','bolehSimpan','dokumen','permohonan','bolehKemaskiniProfil','senaraiDokumen'));
    }

    public function peringkatProfil($ipt=0)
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

    public function kursusProfil($kodperingkat=0,$ipt=0)
    {

        $kursusData['data'] = Kursus::orderby("nama_kursus","asc")
            // ->select('id_institusi','kod_peringkat','nama_kursus')
            ->where('kod_peringkat',$kodperingkat)
            ->where('id_institusi',$ipt)
            ->get();

        return response()->json($kursusData);

    }

    public function simpanProfilPelajar(Request $request)
    {  
        $rekod = self::rekodProfilPelajar();
        abort_unless($rekod, 403);
        [$akademik, $permohonan] = $rekod;

        $smoku = Smoku::findOrFail($akademik->smoku_id);
        $butiran_pelajar = ButiranPelajar::where('smoku_id',$smoku->id)->first();
        $waris = Waris::where('smoku_id',$smoku->id)->first();

        if ($this->profilDikunciSemasaTajaan($akademik, $permohonan)) {
            return back()->with('failed', 'Maklumat peribadi dan peringkat pengajian hanya boleh dikemaskini ketika tempoh pembukaan sistem.');
        }

        $tukarPeringkat = $request->peringkat_pengajian != $akademik->peringkat_pengajian;
        if ($tukarPeringkat && $permohonan->status >= 6) {
            return back()->with('failed', 'Maklumat peringkat pengajian tidak boleh dikemaskini.');
        }

        $dokumen1 = Dokumen::where('permohonan_id', $permohonan->id)->where('id_dokumen', 1)->first();
        $dokumen2 = Dokumen::where('permohonan_id', $permohonan->id)->where('id_dokumen', 2)->first();

        // Get the current values
        $currentValues = [
            'nama' => $smoku->nama,
            'no_kp' => $smoku->no_kp,
            'tarikh_lahir' => $smoku->tarikh_lahir,
            'umur' => $smoku->umur,
            'keturunan' => $smoku->keturunan,
            'email' => $smoku->email,
            'no_akaun_bank' => $butiran_pelajar->no_akaun_bank,
            'negeri_lahir' => $butiran_pelajar->negeri_lahir,
            'agama' => $butiran_pelajar->agama,
            'alamat_tetap' => $butiran_pelajar->alamat_tetap,
            'alamat_tetap_negeri' => $butiran_pelajar->alamat_tetap_negeri,
            'alamat_tetap_bandar' => $butiran_pelajar->alamat_tetap_bandar,
            'alamat_tetap_poskod' => $butiran_pelajar->alamat_tetap_poskod,
            'parlimen' => $butiran_pelajar->parlimen,
            'dun' => $butiran_pelajar->dun,
            'alamat_surat_menyurat' => $butiran_pelajar->alamat_surat_menyurat,
            'alamat_surat_negeri' => $butiran_pelajar->alamat_surat_negeri,
            'alamat_surat_bandar' => $butiran_pelajar->alamat_surat_bandar,
            'alamat_surat_poskod' => $butiran_pelajar->alamat_surat_poskod,
            'tel_bimbit' => $butiran_pelajar->tel_bimbit,
            'tel_rumah' => $butiran_pelajar->tel_rumah,
            'status_pekerjaan' => $butiran_pelajar->status_pekerjaan,
            'pekerjaan' => $butiran_pelajar->pekerjaan,
            'pendapatan' => $butiran_pelajar->pendapatan,
            'nama_waris' => $waris->nama_waris,
            'no_kp_waris' => $waris->no_kp_waris,
            'no_pasport_waris' => $waris->no_pasport_waris,
            'tel_bimbit_waris' => $waris->tel_bimbit_waris,
            'hubungan_lain_waris' => $waris->hubungan_lain_waris,
            'alamat_waris' => $waris->alamat_waris,
            'alamat_negeri_waris' => $waris->alamat_negeri_waris,
            'alamat_bandar_waris' => $waris->alamat_bandar_waris,
            'alamat_poskod_waris' => $waris->alamat_poskod_waris,
            'pekerjaan_waris' => $waris->pekerjaan_waris,
            'pendapatan_waris' => $waris->pendapatan_waris,
            'id_institusi' => $akademik->id_institusi,
            'no_pendaftaran_pelajar' => $akademik->no_pendaftaran_pelajar,
            'peringkat_pengajian' => $akademik->peringkat_pengajian,
            'nama_kursus' => $akademik->nama_kursus,
            'tempoh_pengajian' => $akademik->tempoh_pengajian,
            'bil_bulan_per_sem' => $akademik->bil_bulan_per_sem,
            'sesi' => $akademik->sesi,
            'mod' => $akademik->mod,
            'tarikh_mula' => $akademik->tarikh_mula,
            'tarikh_tamat' => $akademik->tarikh_tamat,
            'sumber_biaya' => $akademik->sumber_biaya,
            'sumber_lain' => $akademik->sumber_lain,
            'nama_penaja' => $akademik->nama_penaja,
            'penaja_lain' => $akademik->penaja_lain,
            'dokumen' => $dokumen1->dokumen ?? '',
            'catatan' => $dokumen1->catatan ?? '',
            'dokumen' => $dokumen2->dokumen ?? '',
            'catatan' => $dokumen2->catatan ?? ''
        ];
        

        // Update the values
        $smoku->update([
            'nama' => strtoupper($request->nama_pelajar),
            'email' => $request->emel,
        ]);

        User::where('no_kp',Auth::user()->no_kp)
        ->update([
            'nama' => strtoupper($request->nama_pelajar),
            'no_kp' => $request->no_kp,
            'email' => $request->emel
        ]);

        if($butiran_pelajar != null) {
            ButiranPelajar::where('smoku_id' ,$smoku->id)
                ->update([
                    'emel' => $request->emel,
                    'no_akaun_bank' => $request->no_akaun_bank,
                    'negeri_lahir' => $request->negeri_lahir,
                    'agama' => $request->agama,
                    'alamat_tetap' => strtoupper($request->alamat_tetap),
                    'alamat_tetap_negeri' => $request->alamat_tetap_negeri,
                    'alamat_tetap_bandar' => $request->alamat_tetap_bandar,
                    'alamat_tetap_poskod' => $request->alamat_tetap_poskod,
                    'parlimen' => $request->parlimen,
                    'dun' => $request->dun,
                    'alamat_surat_menyurat' => strtoupper($request->alamat_surat_menyurat),
                    'alamat_surat_negeri' => $request->alamat_surat_negeri,
                    'alamat_surat_bandar' => $request->alamat_surat_bandar,
                    'alamat_surat_poskod' => $request->alamat_surat_poskod,
                    'tel_bimbit' => str_replace('-', '', $request->tel_bimbit),
                    'tel_rumah' => str_replace('-', '', $request->tel_rumah),
                    'status_pekerjaan' => $request->status_pekerjaan,
                    'pekerjaan' => strtoupper($request->pekerjaan),
                    'pendapatan' => $request->pendapatan
    
                ]);
        }

        if($waris != null) {
            Waris::where('smoku_id' ,$smoku->id)
                ->update([
                    'nama_waris' => strtoupper($request->nama_waris),
                    'no_kp_waris' => $request->no_kp_waris,
                    'no_pasport_waris' => $request->no_pasport_waris,
                    'tel_bimbit_waris' => str_replace('-', '', $request->tel_bimbit_waris),
                    'hubungan_waris' => $request->hubungan_waris,
                    'hubungan_lain_waris' => $request->hubungan_lain_waris,
                    'alamat_waris' => strtoupper($request->alamat_waris),
                    'alamat_negeri_waris' => $request->alamat_negeri_waris,
                    'alamat_bandar_waris' => $request->alamat_bandar_waris,
                    'alamat_poskod_waris' => $request->alamat_poskod_waris,
                    'pekerjaan_waris' => strtoupper($request->pekerjaan_waris),
                    'pendapatan_waris' => $request->pendapatan_waris
    
                ]);
        }

        $runningNumber = rand(1000, 9999);
        $uploadPath = 'assets/dokumen/permohonan';

        $docRules = DokumenUpload::rules('nullable|file|mimes:pdf,jpg,jpeg,png');
        $senaraiDokumen = BkDokumen::where('status', 1)->get();
        $request->validate(
            $senaraiDokumen
                ->mapWithKeys(fn ($dokumen) => ["upload_{$dokumen->input_name}" => $docRules])
                ->toArray()
        );

        $documentTypes = $senaraiDokumen->pluck('kod_dokumen', 'input_name')->toArray();
        $documentJenis = $senaraiDokumen->pluck('jenis_dokumen', 'input_name')->toArray();

        foreach ($documentTypes as $inputName => $idDokumen) {
            $file = $request->file("upload_$inputName");
            // dd($file);

            // Define note field name dynamically
            $noteField = "nota_$inputName";
            $noteContent = $request->input($noteField);

            // Check if the document already exists
            $existingDocument = Dokumen::where('permohonan_id', $permohonan->id)
                ->where('id_dokumen', $idDokumen)
                ->first();

            if ($file) {
                // Generate new filename
                $extension = strtolower($file->getClientOriginalExtension());
                $newFilename = Str::uuid()->toString() . '.' . $extension;
                // dd($newFilename);
                // Move the file to the designated path
                $file->move($uploadPath, $newFilename);

                if ($existingDocument) {
                    // Optionally delete the old file
                    if (file_exists("$uploadPath/{$existingDocument->dokumen}")) {
                        unlink("$uploadPath/{$existingDocument->dokumen}");
                    }

                    // Update the existing document record
                    $existingDocument->dokumen = $newFilename;
                    $existingDocument->catatan = $noteContent;
                    $existingDocument->jenis_dokumen = $documentJenis[$inputName] ?? $existingDocument->jenis_dokumen;
                    $existingDocument->save();
                } else {
                    // Create a new document record
                    $data = new Dokumen();
                    $data->permohonan_id = $permohonan->id;
                    $data->id_dokumen = $idDokumen;
                    $data->jenis_dokumen = $documentJenis[$inputName] ?? null;
                    $data->dokumen = $newFilename;
                    $data->catatan = $noteContent;
                    $data->save();
                }
            } 
            // else if ($existingDocument) {
                
            //     // Update the existing document record
            //     $existingDocument->catatan = $noteContent;
            //     $existingDocument->save();
                
            // }
        }


        // Check if any updates were made
        $updatedValues = [
            'nama' => $request->nama_pelajar,
            'no_kp' => $request->no_kp,
            'tarikh_lahir' => $request->tarikh_lahir,
            'umur' => intval($request->umur),
            'keturunan' => $request->keturunan,
            'email' => $request->emel,
            'no_akaun_bank' => $request->no_akaun_bank,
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
            'tel_rumah' => $request->tel_rumah ?? "",
            'status_pekerjaan' => $request->status_pekerjaan,
            'pekerjaan' => $request->pekerjaan ?? "",
            'pendapatan' => $request->pendapatan,
            'nama_waris' => $request->nama_waris,
            'no_kp_waris' => $request->no_kp_waris,
            'no_pasport_waris' => $request->no_pasport_waris,
            'tel_bimbit_waris' => $request->tel_bimbit_waris,
            'hubungan_lain_waris' => $request->hubungan_lain_waris,
            'alamat_waris' => $request->alamat_waris,
            'alamat_negeri_waris' => $request->alamat_negeri_waris,
            'alamat_bandar_waris' => $request->alamat_bandar_waris,
            'alamat_poskod_waris' => $request->alamat_poskod_waris,
            'pekerjaan_waris' => $request->pekerjaan_waris,
            'pendapatan_waris' => $request->pendapatan_waris,
            'id_institusi' => $request->id_institusi,
            'no_pendaftaran_pelajar' => $request->no_pendaftaran_pelajar,
            'peringkat_pengajian' => $request->peringkat_pengajian,
            'nama_kursus' => $request->nama_kursus,
            'tempoh_pengajian' => $request->tempoh_pengajian,
            'bil_bulan_per_sem' => $request->bil_bulan_per_sem,
            'sesi' => $request->sesi,
            'mod' => $request->mod,
            'tarikh_mula' => $request->tarikh_mula,
            'tarikh_tamat' => $request->tarikh_tamat,
            'sumber_biaya' => $request->sumber_biaya,
            'sumber_lain' => $request->sumber_lain,
            'nama_penaja' => $request->nama_penaja,
            'penaja_lain' => $request->penaja_lain,
            'dokumen' => $dokumen1->dokumen ?? '',
            'catatan' => $request->input("nota_akaunBank"),
            'dokumen' => $dokumen2->dokumen ?? '',
            'catatan' => $request->input("nota_suratTawaran")
        ];

        
        if ($currentValues != $updatedValues) {
            $this->simpanAkademikProfil($request, $akademik, $permohonan, $tukarPeringkat);

            return back()->with('success', 'Maklumat profil berjaya dikemaskini.');
        }

        return back();
    }

    private function simpanAkademikProfil(Request $request, Akademik $akademik, Permohonan $permohonan, bool $tukarPeringkat): void
    {
        DB::transaction(function () use ($request, $akademik, $permohonan, $tukarPeringkat) {
            $data = [
                'id_institusi' => $request->id_institusi,
                'no_pendaftaran_pelajar' => $request->no_pendaftaran_pelajar,
                'nama_kursus' => $request->nama_kursus,
                'tempoh_pengajian' => $request->tempoh_pengajian,
                'bil_bulan_per_sem' => $request->bil_bulan_per_sem,
                'sesi' => $request->sesi,
                'mod' => $request->mod,
                'tarikh_mula' => $request->tarikh_mula,
                'tarikh_tamat' => $request->tarikh_tamat,
                'sumber_biaya' => $request->sumber_biaya,
                'sumber_lain' => $request->sumber_lain,
                'nama_penaja' => $request->nama_penaja,
                'penaja_lain' => $request->penaja_lain,
            ];

            if ($tukarPeringkat) {
                $data['peringkat_pengajian'] = $request->peringkat_pengajian;
                $program = substr($permohonan->program, 0, 1);
                Permohonan::whereKey($permohonan->id)->update([
                    'no_rujukan_permohonan' => $program.'/'.$request->peringkat_pengajian.'/'.Auth::user()->no_kp,
                ]);
            }

            Akademik::whereKey($akademik->id)->where('smoku_id', $akademik->smoku_id)
                ->where('status', 1)->update($data);
        });
    }

    private function profilDikunciSemasaTajaan(?Akademik $akademik, ?Permohonan $permohonan): bool
    {
        return $this->masihDalamTempohTajaan($akademik, $permohonan)
            && !$this->dalamTempohPembukaanPermohonan();
    }

    private function masihDalamTempohTajaan(?Akademik $akademik, ?Permohonan $permohonan): bool
    {
        if (!$akademik || !$permohonan || !in_array((int) $permohonan->status, [6, 8], true)) {
            return false;
        }

        if (!$akademik->tarikh_mula || !$akademik->tarikh_tamat) {
            return false;
        }

        $tarikhMula = Carbon::parse($akademik->tarikh_mula)->startOfDay();
        $tarikhTamat = Carbon::parse($akademik->tarikh_tamat)->endOfDay();

        return Carbon::now()->between($tarikhMula, $tarikhTamat);
    }

    private function dalamTempohPembukaanPermohonan(): bool
    {
        $tarikhIklan = TarikhIklan::orderBy('created_at', 'desc')->first();

        if (!$tarikhIklan) {
            return false;
        }

        $tarikhMula = Carbon::parse($tarikhIklan->tarikh_mula . ' ' . $tarikhIklan->masa_mula);
        $tarikhTamat = Carbon::parse($tarikhIklan->tarikh_tamat . ' ' . $tarikhIklan->masa_tamat);

        return Carbon::now()->between($tarikhMula, $tarikhTamat);
    }

    public function suratTawaran()
    {
        $smoku_id = Smoku::where('no_kp', Auth::user()->no_kp)->first();

        $permohonan = Permohonan::orderBy('id', 'desc')
            ->where('smoku_id', $smoku_id->id)
            ->get();
        // dd($permohonan);    

        return view('kemaskini.pelajar.surat_tawaran', compact('permohonan'));
        
    }

    public function muatTurunSuratTawaran($permohonanId)
    {
        // Get the "permohonan" data based on $permohonanId
        $permohonan = Permohonan::where('id', $permohonanId)->first();
        // dd($permohonan);
        $maklumat_kementerian = MaklumatKementerian::first();
        

        if($permohonan->program=="BKOKU"){
            $kandungan_surat = SuratTawaran::first();
            // Load the view into an HTML string
            $html = view('kemaskini.pelajar.surat_tawaran_pdf', compact('permohonan', 'maklumat_kementerian','kandungan_surat'))->render();
        } else if($permohonan->program=="PPK") {
            $kandungan_surat = SuratTawaran::find(2);
            // Load the view into an HTML string
            $html = view('kemaskini.pelajar.surat_tawaran_pdfPPK', compact('permohonan', 'maklumat_kementerian','kandungan_surat'))->render();
        }

        

        // Create Dompdf options
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);

        // Set the chroot to the public directory
        $options->set('chroot', public_path());

        // Create Dompdf instance with options
        $pdf = new Dompdf($options);

        // Load HTML into Dompdf
        $pdf->loadHtml($html);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Render the PDF
        $pdf->render();

        // Get the total number of pages
        $totalPages = $pdf->getCanvas()->get_page_count();

        // Add page numbers using CSS
        $pdf->getCanvas()->page_text(290, 810, "{PAGE_NUM} - {PAGE_COUNT}", null, 10);

        // Stream the PDF
        return $pdf->stream('SuratTawaran_'.$permohonanId.'.pdf');
    }

}
