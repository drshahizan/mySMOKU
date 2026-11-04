<?php

namespace App\Http\Controllers;

use App\Exports\DokumenSPBB2;
use App\Exports\DokumenSPBB2a;
use App\Exports\DokumenSPBB3;
use App\Exports\DokumenSPBB4;
use App\Exports\DokumenSPPB1;
use App\Exports\DokumenSPPB1a;
use App\Exports\PermohonanLayak;
use App\Http\Controllers\Controller;
use App\Mail\PermohonanHantar;
use App\Mail\TuntutanHantar;
use App\Models\Agama;
use App\Models\BkDokumen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Smoku;
use App\Models\ButiranPelajar;
use App\Models\Waris;
use App\Models\Akademik;
use App\Models\Permohonan;
use App\Models\SejarahPermohonan;
use App\Models\User;
use App\Models\InfoIpt;
use App\Models\PeringkatPengajian;
use App\Models\Kursus;
use App\Models\Mod;
use App\Models\SumberBiaya;
use App\Models\Penaja;
use App\Models\Status;
use App\Models\JenisOku;
use App\Models\Dokumen;
use App\Models\Hubungan;
use App\Models\Negeri;
use App\Models\Bandar;
use App\Models\DokumenESP;
use App\Models\Dun;
use App\Models\EmelKemaskini;
use App\Models\Tuntutan;
use App\Models\TuntutanItem;
use App\Models\SejarahTuntutan;
use App\Models\Peperiksaan;
use App\Models\Saringan;
use App\Models\Kelulusan;
use App\Models\Keturunan;
use App\Models\MaklumatBank;
use App\Models\Parlimen;
use App\Exports\TuntutanLayak;
use App\Imports\ModifiedPermohonanImport;
use App\Imports\ModifiedTuntutanImport;
use App\Mail\MailDaftarPentadbir;
use App\Mail\PengesahanCGPA;
use App\Models\JumlahTuntutan;
use App\Models\Role;
use App\Models\SaringanTuntutan;
use App\Models\SenaraiBank;
use App\Models\SesiSalur;
use App\Models\TarikhIklan;
use App\Models\TukarInstitusi;
use Carbon\Carbon;
use DateInterval;
use DateTime;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use JsonException;
use Maatwebsite\Excel\Facades\Excel;

class PenyelarasController extends Controller
{
    public function index()
    {
        $ipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($ipt && $ipt->id_induk != null && $ipt->id_induk == $ipt->id_institusi) {
            // user di IPT induk → boleh tengok semua anak
            $idInstitusiList = InfoIpt::where('id_induk', Auth::user()->id_institusi)
                ->pluck('id_institusi')
                ->toArray();
        } else {
            // user di IPT anak / tiada induk → tengok IPT sendiri sahaja
            $idInstitusiList = [Auth::user()->id_institusi];
        }

        $smoku = Smoku::leftJoin('smoku_akademik as sa', function ($join) {
                $join->on('sa.smoku_id', '=', 'smoku.id')
                    ->where('sa.status', 1);
            })
            ->leftJoin('smoku_penyelaras', 'smoku_penyelaras.smoku_id', '=', 'smoku.id')
            ->leftJoin('users', 'users.id', '=', 'smoku_penyelaras.penyelaras_id')
            ->leftJoin('permohonan as p', function ($join) {
                $join->on('p.smoku_id', '=', 'smoku.id')
                    ->where(function ($w) {
                        $w->whereRaw("
                            CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(p.no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED)
                            = sa.peringkat_pengajian
                        ")
                        ->orWhereRaw("
                            NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(p.no_rujukan_permohonan,'/',2),'/',-1), '') IS NULL
                        ");
                    });
            })

            ->where(function ($q) use ($idInstitusiList) {
                $q->whereIn('sa.id_institusi', $idInstitusiList)
                  ->orWhere(function ($q2) {
                      $q2->whereNull('sa.id_institusi')
                         ->where('users.id_institusi', Auth::user()->id_institusi);
                  });
            })

            ->where(function ($q) {
                $q->where(function ($q2) {
                        $q2->where('p.status', '<', 2)
                        ->orWhereNull('p.status');
                    })
                ->orWhereRaw("
                    (SELECT p2.status
                    FROM permohonan p2
                    WHERE p2.smoku_id = smoku.id
                    ORDER BY p2.id DESC
                    LIMIT 1) = 9
                ");
            })

            ->select('smoku.*', 'sa.*', 'p.status', 'p.id as permohonan_id', 'users.nama as penyelaras_nama', 'smoku.id as smoku_id')
            ->get();



        return view('dashboard.penyelaras_bkoku.dashboard', compact('smoku'));
    }

    public function store(Request $request)
    {
        //using api smoku
        $request->validate([
            'no_kp' => ['required', 'digits:12'],
        ]);
        $nokp_in = $request->no_kp;

        $headers = [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer knhnxYoATGLiN5WxErU6SVVw8c9xhw09vQ3KRPkOtcH3O0CYh21wDA4CsypX',
        ];
        $client = new Client();
        $url = 'https://oku.jkm.gov.my/api/oku/' . $request->no_kp;
        // $url = 'https://oku-staging.jkm.gov.my/api/oku/' . $request->no_kp;
        try {
            $guzzleRequest = $client->get($url, ['headers' => $headers]);
        } catch (GuzzleException $e) {
            Log::warning('JKM API request failed', [
                'no_kp' => $request->no_kp,
                'message' => $e->getMessage(),
            ]);
            return redirect()->route('penyelaras.dashboard')
                ->with('failed', 'Perkhidmatan JKM tidak dapat dicapai. Sila cuba lagi.');
        }

        $response = $guzzleRequest->getBody()->getContents();
        $status = $guzzleRequest->getStatusCode();

        if ($status !== 200 || $response === '') {
            Log::warning('JKM API non-200 response', [
                'no_kp' => $request->no_kp,
                'status' => $status,
            ]);
            return redirect()->route('penyelaras.dashboard')
                ->with('failed', 'Maklumat JKM tidak dapat diambil. Sila cuba lagi.');
        }

        // Parse the JSON string
        try {
            $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            Log::warning('JKM API invalid JSON', [
                'no_kp' => $request->no_kp,
                'message' => $e->getMessage(),
            ]);
            return redirect()->route('penyelaras.dashboard')
                ->with('failed', 'Maklumat JKM tidak sah. Sila cuba lagi.');
        }
        
        // Access the "data" field
        $dataField = [];
        if (isset($data['data'])) {
            $dataField = $data['data'];
            
            // Now, $dataField contains the "data" array
            $no_kp = $dataField['NO_ID'];
           
            $jantina = isset($dataField['JANTINA']) ? substr($dataField['JANTINA'], 0, 1) : null;
            $tarikh_lahir = $dataField['TARIKH_LAHIR'];
            $tarikhLahirDate = DateTime::createFromFormat('d/m/Y', $tarikh_lahir);
            $formattedDate = $tarikhLahirDate->format('Y-m-d');

            $kategori = $dataField['KATEGORI'];
            $jenis_oku = JenisOku::where('kecacatan',$kategori)->first();
            // dd($dataField['NO_DAFTAR_OKU']);
            if ($jenis_oku !== null) {
                $kod_oku = $jenis_oku->kod_oku;
            } else {
                $kod_oku = isset($dataField['NO_DAFTAR_OKU']) && !empty($dataField['NO_DAFTAR_OKU'])
                   ? substr($dataField['NO_DAFTAR_OKU'], 0, 2)
                   : null;
            }

            $keturunan = $dataField['KETURUNAN'];
            $kod = Keturunan::where('keturunan',$keturunan)->first();
            if ($kod !== null) {
                $kod_keturunan = $kod->kod_keturunan;
            } else {
                $kod_keturunan = null;
            }

            $hubungan = $dataField['HUBUNGAN_WARIS'];
            $kod = Hubungan::where('hubungan',$hubungan)->first();
            if ($kod !== null) {
                $kod_hubungan = $kod->kod_hubungan;
            } else {
                $kod_hubungan = null;
            }

            Smoku::updateOrInsert(
                ['no_kp' => $dataField['NO_ID']], // Condition to find the record
                [
                    'no_id_tentera' => $dataField['NO_ID_TENTERA'],
                    'nama' => $dataField['NAMA_PENUH'],
                    'no_daftar_oku' => $dataField['NO_DAFTAR_OKU'],
                    'kategori' => $kod_oku,
                    'jantina' => $jantina,
                    'tarikh_lahir' => $formattedDate,
                    'umur' => $dataField['UMUR'],
                    'keturunan' => $kod_keturunan,
                    'tel_rumah' => $dataField['TEL_RUMAH'],
                    'tel_bimbit' => $dataField['TEL_BIMBIT'],
                    'email' => $dataField['EMEL'],
                    'pekerjaan' => $dataField['PEKERJAAN'],
                    'pendapatan' => $dataField['PENDAPATAN'],
                    'status_pekerjaan' => $dataField['STATUS_PEKERJAAN'],
                    'alamat_tetap' => $dataField['ALAMAT_TETAP'],
                    'alamat_surat_menyurat' => $dataField['ALAMAT_SURAT_MENYURAT'],
                    'nama_waris' => $dataField['NAMA_WARIS'],
                    'tel_bimbit_waris' => $dataField['TEL_BIMBIT_WARIS'],
                    'hubungan_waris' => $kod_hubungan,
                    'pekerjaan_waris' => $dataField['PEKERJAAN_WARIS'],
                    // 'pendapatan_waris' => $dataField['PENDAPATAN_WARIS'],
                    'updated_at' => DB::raw('NOW()')
                ],
                [
                    'created_at' => DB::raw('NOW()')
                ]
            );

            $smoku = Smoku::where([['no_kp', '=', $no_kp]])->first();
            // dd($smoku);
            $penyelaras = DB::table('smoku_penyelaras')
                ->join('users', 'users.id', '=', 'smoku_penyelaras.penyelaras_id')
                ->leftJoin('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'users.id_institusi')
                ->where('smoku_penyelaras.smoku_id', '=', $smoku->id)
                ->select(
                    'smoku_penyelaras.*',
                    'users.nama as penyelaras_nama',
                    'users.id_institusi as penyelaras_id_institusi',
                    'bk_info_institusi.nama_institusi as penyelaras_nama_institusi'
                )
                ->first();
            // dd($penyelaras);

            if ($smoku != null) {
                if ($penyelaras == null) {
                    $akademik = Akademik::leftJoin('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'smoku_akademik.id_institusi')
                        ->where('smoku_akademik.smoku_id', $smoku->id)
                        ->where('smoku_akademik.status', 1)
                        ->select('smoku_akademik.id_institusi', 'bk_info_institusi.nama_institusi')
                        ->first();

                    if ($akademik != null && $akademik->nama_institusi != null) {
                        return redirect()->route('penyelaras.dashboard')->with($no_kp)
                            ->with('failed', 'Pelajar ' . $no_kp . ' sudah didaftarkan di:<br>Institusi: ' . $akademik->nama_institusi);
                    }

                    DB::table('smoku_penyelaras')->insert([
                        'smoku_id' => $smoku->id,
                        'penyelaras_id' => Auth::user()->id,
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    if ((string) $penyelaras->penyelaras_id_institusi === (string) Auth::user()->id_institusi) {
                        $namaPenyelaras = $penyelaras->penyelaras_nama ?? 'penyelaras';
                        $namaInstitusi = $penyelaras->penyelaras_nama_institusi ?? 'institusi ini';
                        return redirect()->route('penyelaras.dashboard')->with($no_kp)
                            ->with('failed', 'Pelajar ' . $no_kp . ' sudah didaftarkan oleh:<br>Penyelaras: ' . $namaPenyelaras . '<br>Institusi: ' . $namaInstitusi);
                    }

                    $namaPenyelaras = $penyelaras->penyelaras_nama ?? 'lain';
                    $namaInstitusi = $penyelaras->penyelaras_nama_institusi ?? 'institusi lain';
                    return redirect()->route('penyelaras.dashboard')->with($no_kp)
                        ->with('failed', 'Pelajar ' . $no_kp . ' sudah didaftarkan oleh:<br>Penyelaras: ' . $namaPenyelaras . '<br>Institusi: ' . $namaInstitusi);
                }
            }

            $smoku = Smoku::where('no_kp', $no_kp)->first();
            $id =  $smoku->id;
            $no_kp =  $smoku->no_kp;
            $smoku_id = $request->session()->put('id',$id);
            $no_kp = $request->session()->put('no_kp',$no_kp);
            
            return redirect()->route('penyelaras.dashboard')->with($smoku_id,$no_kp)
            ->with('success', $no_kp. ' Sah sebagai OKU berdaftar dengan JKM.');
        } 
        else 
        {
            return redirect()->route('penyelaras.dashboard')
            ->with('failed', $nokp_in. ' Bukan OKU yang berdaftar dengan JKM.');
        }
        
        /*
        $request->validate([
            'no_kp' => ['required', 'string'],
        ]);

        $smoku=Smoku::where([['no_kp', '=', $request->no_kp]])->first();

        if ($smoku != null) {
                DB::table('smoku_penyelaras')->insert([
                    'smoku_id' => $smoku->id,
                    'penyelaras_id' => Auth::user()->id,
                    'status' => '1',
                    'created_at' => now(), // sebab tak guna model
                    'updated_at' => now(),
                ]);
                
                $id =  $smoku->id;
                $no_kp =  $smoku->no_kp;
                $smoku_id = $request->session()->put('id',$id);
                $no_kp = $request->session()->put('no_kp',$no_kp);
                return redirect()->route('penyelaras.dashboard')->with($smoku_id,$no_kp)
                ->with('success', $no_kp. ' Sah sebagai OKU berdaftar dengan JKM.');
            } 
            else {
                $nokp_in = $request->nokp;
                return redirect()->route('penyelaras.dashboard')
                ->with('failed', $nokp_in. ' Bukan OKU yang berdaftar dengan JKM.');
            }
            */
    }

    public function deletePendaftaran($id)
    {
        DB::table('smoku_penyelaras')->where('smoku_id',$id)->delete();
        
        return redirect()->route('penyelaras.dashboard')->with('success', 'Pendaftaran pelajar telah di padam.');
    }

    public function permohonanBaharu($id)
    {
        set_time_limit(1200);
        
        $smoku = Smoku:: join('bk_jantina','bk_jantina.kod_jantina','=','smoku.jantina')
            ->leftJoin('bk_keturunan', 'bk_keturunan.kod_keturunan', '=', 'smoku.keturunan')
            ->leftJoin('bk_hubungan','bk_hubungan.kod_hubungan','=','smoku.hubungan_waris')
            ->join('bk_jenis_oku','bk_jenis_oku.kod_oku','=','smoku.kategori')
            ->where('smoku.id', $id)
            ->get(['smoku.*', 'bk_jantina.*', 'bk_keturunan.*', 'bk_hubungan.*', 'bk_jenis_oku.*']);
        
        $biaya = SumberBiaya::all()->where('kod_biaya','!=','2')->sortBy('kod_biaya');
        $penaja = Penaja::all()->sortBy('kod_penaja');
        $penajaArray = $penaja->toArray();
        $hubungan = Hubungan::all()->sortBy('kod_hubungan');
        $negeri = Negeri::orderby("kod_negeri","asc")->select('id','negeri','kod_negeri')->get();
        $bandar = Bandar::orderby("id","asc")->select('id','bandar')->get();
        $agama = Agama::orderby("id","asc")->select('id','agama')->get();
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if($infoipt ->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi){
            $infoipt = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        else if($infoipt ->id_induk != null && $infoipt ->id_induk != $infoipt ->id_institusi){
            $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->get();
        }
        else{
            $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->get();
        }
        // dd($infoipt);
        $peringkat = PeringkatPengajian::all()->sortBy('kod_peringkat');
        $kursus = Kursus::all()->sortBy('nama_kursus');
        $mod = Mod::all()->sortBy('kod_mod');
        $keturunan = Keturunan::all()->sortBy('id');
        $parlimen = Parlimen::orderby("id","asc")->get();
        $dun = Dun::orderby("id","asc")->get();

        $akademik = Akademik::orderBy('id', 'desc')
            ->where('smoku_id', $id)
            ->where('status', 1)
            ->first();
        if ($akademik) {
        $permohonan = Permohonan::orderBy('id', 'desc')
            ->where('smoku_id', $id)
            ->where(function ($q) use ($akademik) {
                $q->whereRaw("
                    CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED) = ?
                ", [$akademik->peringkat_pengajian])

                ->orWhereRaw("
                    NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(no_rujukan_permohonan,'/',2),'/',-1), '') IS NULL
                ");
            })
            ->first();
        }else{
            $permohonan = Permohonan::orderby("id","desc")->where('smoku_id', $id)->first();
        }

        $butiranPelajar = Smoku::orderBy('permohonan.id', 'desc')
        ->leftJoin('smoku_butiran_pelajar','smoku_butiran_pelajar.smoku_id','=','smoku.id')
        ->leftJoin('smoku_waris','smoku_waris.smoku_id','=','smoku.id')
        ->leftJoin('smoku_akademik','smoku_akademik.smoku_id','=','smoku.id')
        ->leftJoin('permohonan','permohonan.smoku_id','=','smoku.id')
        ->leftJoin('bk_jantina','bk_jantina.kod_jantina','=','smoku.jantina')
        ->leftJoin('bk_keturunan', 'bk_keturunan.kod_keturunan', '=', 'smoku.keturunan')
        ->leftJoin('bk_hubungan','bk_hubungan.kod_hubungan','=','smoku.hubungan_waris')
        ->leftJoin('bk_jenis_oku','bk_jenis_oku.kod_oku','=','smoku.kategori')
        ->leftJoin('bk_parlimen','bk_parlimen.id','=','smoku_butiran_pelajar.parlimen')
        ->where('smoku.id', $id)
        ->select([
            'smoku_butiran_pelajar.*',
            DB::raw('COALESCE(smoku_butiran_pelajar.alamat_tetap, smoku.alamat_tetap) as alamat_tetap_baru'),
            DB::raw('COALESCE(smoku_butiran_pelajar.alamat_surat_menyurat, smoku.alamat_surat_menyurat) as alamat_surat_baru'),
            DB::raw('COALESCE(smoku_butiran_pelajar.tel_bimbit, smoku.tel_bimbit) as tel_bimbit_baru'),
            DB::raw('COALESCE(smoku_butiran_pelajar.status_pekerjaan, smoku.status_pekerjaan) as status_pekerjaan_baru'),
            DB::raw('COALESCE(smoku_butiran_pelajar.pekerjaan, smoku.pekerjaan) as pekerjaan_baru'),
            DB::raw('COALESCE(smoku_butiran_pelajar.pendapatan, smoku.pendapatan) as pendapatan_baru'),
            DB::raw('COALESCE(smoku_butiran_pelajar.tel_rumah, smoku.tel_rumah) as tel_rumah_baru'),
            'smoku.*','smoku_waris.*','smoku_akademik.*','permohonan.*', 'bk_jantina.*', 'bk_keturunan.*', 'bk_hubungan.*', 'bk_jenis_oku.*', 'bk_parlimen.*', 'bk_parlimen.id as id_parlimen'
        ])
        ->first();

        if ($butiranPelajar) {
            $fillAddressParts = function ($address, $negeriId, $bandarId, $poskod) use ($negeri) {
                $address = trim((string) $address);

                if ($address === '') {
                    return [$negeriId, $bandarId, $poskod];
                }

                if (empty($poskod) && preg_match('/\b(\d{5})\b/', $address, $matches)) {
                    $poskod = $matches[1];
                }

                if (empty($negeriId)) {
                    $normalizedAddress = Str::upper($address);

                    $matchedNegeri = $negeri
                        ->sortByDesc(fn ($item) => strlen($item->negeri))
                        ->first(fn ($item) => Str::contains($normalizedAddress, Str::upper($item->negeri)));

                    if ($matchedNegeri) {
                        $negeriId = $matchedNegeri->id;
                    }
                }

                if (empty($bandarId) && !empty($negeriId)) {
                    $normalizedAddress = Str::upper($address);

                    $matchedBandar = Bandar::where('negeri_id', $negeriId)
                        ->get(['id', 'bandar'])
                        ->sortByDesc(fn ($item) => strlen($item->bandar))
                        ->first(fn ($item) => Str::contains($normalizedAddress, Str::upper($item->bandar)));

                    if ($matchedBandar) {
                        $bandarId = $matchedBandar->id;
                    }
                }

                return [$negeriId, $bandarId, $poskod];
            };

            [
                $butiranPelajar->alamat_tetap_negeri,
                $butiranPelajar->alamat_tetap_bandar,
                $butiranPelajar->alamat_tetap_poskod,
            ] = $fillAddressParts(
                $butiranPelajar->alamat_tetap_baru,
                $butiranPelajar->alamat_tetap_negeri,
                $butiranPelajar->alamat_tetap_bandar,
                $butiranPelajar->alamat_tetap_poskod
            );

            [
                $butiranPelajar->alamat_surat_negeri,
                $butiranPelajar->alamat_surat_bandar,
                $butiranPelajar->alamat_surat_poskod,
            ] = $fillAddressParts(
                $butiranPelajar->alamat_surat_baru,
                $butiranPelajar->alamat_surat_negeri,
                $butiranPelajar->alamat_surat_bandar,
                $butiranPelajar->alamat_surat_poskod
            );
        }

        if ($permohonan && $permohonan->status >= '1' && $permohonan->status != '9') {
            $dokumen = Dokumen::all()->where('permohonan_id', $permohonan->id);
            return view('permohonan.penyelaras_bkoku.permohonan_view', compact('butiranPelajar','hubungan','negeri','bandar','infoipt','peringkat','mod','biaya','penaja','penajaArray','dokumen','agama','parlimen','dun','keturunan','permohonan'));
        } else {
            return view('permohonan.penyelaras_bkoku.permohonan_baharu', compact('smoku','hubungan','infoipt','peringkat','mod','kursus','biaya','penaja','penajaArray','negeri','bandar','agama','parlimen','dun','keturunan'));
        }
    }

    public function bandar($idnegeri)
    {
        $dataBandar['data'] = Bandar::orderby("bandar","asc")
            ->select('id','bandar','negeri_id')
            ->where('negeri_id',$idnegeri)
            ->get();

        return response()->json($dataBandar);
    }

    public function peringkat($ipt=0)
    {
        $peringkatData['data'] = Kursus::select('bk_kursus.kod_peringkat','bk_peringkat_pengajian.peringkat')
            ->join('bk_peringkat_pengajian', function ($join) {
                $join->on('bk_kursus.kod_peringkat', '=', 'bk_peringkat_pengajian.kod_peringkat');
            })
            ->where('id_institusi',$ipt)
            ->groupBy('bk_kursus.kod_peringkat','bk_peringkat_pengajian.peringkat')
            ->orderBy('bk_peringkat_pengajian.kod_peringkat','desc')
            ->get();

        return response()->json($peringkatData);
    }

    public function kursus($kodperingkat=0,$ipt=0)
    {
        $kursusData['data'] = Kursus::orderby("nama_kursus","asc")
            // ->select('id_institusi','kod_peringkat','nama_kursus')
            ->where('kod_peringkat',$kodperingkat)
            ->where('id_institusi',$ipt)
            ->select('no_rujukan', 'nama_kursus', 'kod_nec', 'bidang')
            ->get();

        return response()->json($kursusData);

    }

    public function simpan(Request $request)
    {   
        $smoku = Smoku::where('no_kp', '=', $request->no_kp)->first();
        $id = $smoku->id;
        $nokp_pelajar = $smoku->no_kp;

        Smoku::updateOrCreate(
            ['id' => $id],
            [
                'umur' => $request->umur,
                'email' => $request->emel,
                'keturunan' => $request->keturunan,
            ]
        );

        // $permohonan = Permohonan::firstOrNew(['smoku_id' => $id]);

        // $permohonan->program = 'BKOKU';
        // $permohonan->status = '1';

        // $permohonan->save();

        $butiranPelajar = ButiranPelajar::firstOrNew(['smoku_id' => $id]);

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

        // Save the record
        $butiranPelajar->save();

        // Retrieve or create a Waris record based on smoku_id
        $waris = Waris::firstOrNew(['smoku_id' => $id]);

        // Set the attributes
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

        // Save the record
        $waris->save();

        // Retrieve or create a Akademik record based on smoku_id
        $akademik = Akademik::where('smoku_id', $id)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->first();

        if (!$akademik) {
            $akademik = new Akademik();
            $akademik->smoku_id = $id;
            $akademik->status = 1;
        }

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
        $permohonan = Permohonan::where('smoku_id', $id)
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

        if (!$permohonan || $permohonan->status == 9) {
            $permohonan = Permohonan::create(
                [   'smoku_id' => $id,
                    'no_rujukan_permohonan' => 'B'.'/'.$request->peringkat_pengajian.'/'.$nokp_pelajar,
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
                'no_rujukan_permohonan' => 'B/'.$request->peringkat_pengajian.'/'.$nokp_pelajar,
                'program' => 'BKOKU',
                'yuran' => $request->yuran,
                'amaun_yuran' => number_format($request->amaun_yuran, 2, '.', ''),
                'wang_saku' => $request->wang_saku,
                'amaun_wang_saku' => number_format($request->amaun_wang_saku, 2, '.', ''),
                'perakuan' => $request->perakuan,
                // status kekal 1
            ]);
        } elseif ($permohonan->status == 5) {
           $permohonan->update([
                'no_rujukan_permohonan' => 'B/'.$request->peringkat_pengajian.'/'.$nokp_pelajar,
                'program' => 'BKOKU',
                'yuran' => $request->yuran,
                'amaun_yuran' => number_format($request->amaun_yuran, 2, '.', ''),
                'wang_saku' => $request->wang_saku,
                'amaun_wang_saku' => number_format($request->amaun_wang_saku, 2, '.', ''),
                'perakuan' => $request->perakuan,
                // status kekal 5
            ]);
        }   


        if ($isNewPermohonan) {
            SejarahPermohonan::create([
                'smoku_id' => $id,
                'permohonan_id' => $permohonan->id,
                'status' => 1,
            ]);
        }


        //$dokumen = Dokumen::where('smoku_id', '=', $smoku_id->id)->first();
        $permohonan_id = Permohonan::where('smoku_id',$id)->first();

        return redirect()->route('penyelaras.dashboard');
    }

    public function hantar(Request $request)
    {   
        // Some PDFs are detected as octet-stream; validate by extension instead of MIME guess.
        $allowedExt = ['pdf', 'jpg', 'jpeg', 'png'];
        $extRule = function ($attribute, $value, $fail) use ($allowedExt) {
            if (!$value) {
                return;
            }
            $ext = strtolower($value->getClientOriginalExtension());
            if (!in_array($ext, $allowedExt, true)) {
                $fail('The ' . str_replace('_', ' ', $attribute) . ' must be a file of type: pdf, jpg, jpeg, png.');
            }
        };

        Validator::make($request->all(), [
            'akaunBank' => ['nullable', 'file', $extRule],
            'suratTawaran' => ['nullable', 'file', $extRule],
            'invoisResit' => ['nullable', 'file', $extRule],
            'akuanPendapatan' => ['nullable', 'file', $extRule],
            'dokumen' => ['sometimes', 'array'],
            'dokumen.*' => ['nullable', 'file', $extRule],
        ])->validate();

        $smoku_id = Smoku::where('no_kp',$request->no_kp)->first();
        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', '=', $smoku_id->id)->first();
        // dd($permohonan->id);
        
        if ($permohonan != null) {
            Permohonan::where('smoku_id' ,$smoku_id->id)->where('id' ,$permohonan->id)
            ->update([
                'perakuan' => $request->perakuan,
                'tarikh_hantar' => now()->format('Y-m-d'),
                'status' => '2',
            ]); 
        }

        $permohonan_id = Permohonan::orderBy('id', 'desc')->where('smoku_id',$smoku_id->id)->first();
        $mohon = SejarahPermohonan::create([
            'permohonan_id' => $permohonan_id->id,
            'smoku_id' => $smoku_id->id,
            'status' => '2',
    
        ]);
        $mohon->save();

        $permohonan_id = Permohonan::orderBy('id', 'desc')->where('smoku_id',$smoku_id->id)->first();

        // Generate a running number (you can use your logic here)
        $runningNumber = rand(1000, 9999);

        // Create an array to store the document types and their respective IDs
        $documentTypes = [
            'akaunBank' => 1,
            'suratTawaran' => 2,
            'invoisResit' => 3,
            'akuanPendapatan' => 5,
        ];

        foreach ($documentTypes as $inputName => $idDokumen) 
        {
            $file = $request->file($inputName);

            if ($file) {
                $extension = strtolower($file->getClientOriginalExtension());
                $newFilename = Str::uuid()->toString() . '.' . $extension;
                $file->move('assets/dokumen/permohonan', $newFilename);

                // Check if the document already exists
                $existingDocument = Dokumen::where('permohonan_id', $permohonan_id->id)
                    ->where('id_dokumen', $idDokumen)
                    ->first();

                if ($existingDocument) {
                    // Update the existing document
                    $existingDocument->dokumen = $newFilename;
                    $existingDocument->catatan = $request->input("nota_$inputName");
                    $existingDocument->jenis_dokumen = $inputName === 'akuanPendapatan' ? 'akuan_pendapatan' : $existingDocument->jenis_dokumen;
                    $existingDocument->save();
                } else {
                    // Create a new instance of dokumen and set its properties
                    $data = new Dokumen();
                    $data->permohonan_id = $permohonan_id->id;
                    $data->id_dokumen = $idDokumen;
                    $data->jenis_dokumen = $inputName === 'akuanPendapatan' ? 'akuan_pendapatan' : null;
                    $data->dokumen = $newFilename;
                    $data->catatan = $request->input("nota_$inputName");

                    // Save the new instance to the database
                    $data->save();
                }
            }
        }


        //TAMBAHAN FILE - disembunyikan buat sementara
        $dokumen = null;
        $catatan = null;

        // Check if $dokumen is a valid array and $catatan is an array
        if (is_array($dokumen) && is_array($catatan)) {
            foreach ($dokumen as $key => $img) {
                $extension = strtolower($img->getClientOriginalExtension());
                $profileImage = Str::uuid()->toString() . '.' . $extension;
                $img->move('assets/dokumen/permohonan/', $profileImage);
                
                $tambahan = new dokumen();
                $tambahan->permohonan_id = $permohonan_id->id;
                $tambahan->id_dokumen = 4;
                $tambahan->dokumen = $profileImage;
                
                // Check if the corresponding catatan exists, otherwise, set it to null
                $tambahan->catatan = isset($catatan[$key]) ? $catatan[$key] : null;
                
                $tambahan->save();
            }
        } else {
            // Handle cases where $dokumen or $catatan are not valid arrays
        }

        //emel kepada sekretariat - comment asal
        // $user_sekretariat = User::where('tahap',3)->first();
        // $cc = $user_sekretariat->email;
        //emel kepada sekretariat -ada ramai sekretariat
        // $user_sekretariat = User::where('tahap',3)->get();
        // $cc = $user_sekretariat->pluck('email')->toArray();
        // $invalidEmails = [];
        // foreach ($cc as $email_cc) {
        //     if (!filter_var($email_cc, FILTER_VALIDATE_EMAIL)) {
        //         $invalidEmails[] = $email_cc;
        //     }
        // }
        //taknak emel sekretariat


        // COMMENT PROD
        //emel kepada pelajar 
        $emel_pelajar = Smoku::where('id',$smoku_id->id)->first();
        $cc_pelajar = $emel_pelajar->email;

        //emel kepada penyelaras
        $user = User::where('no_kp',Auth::user()->no_kp)->first();

        $catatan = "testing";
        $emel = EmelKemaskini::where('emel_id',13)->first();

        if (empty($invalidEmails)) 
        {
            Mail::to($user->email)->cc($cc_pelajar)->send(new PermohonanHantar($catatan, $emel));
        } 
        else 
        {
            foreach ($invalidEmails as $invalidEmail) {
                Log::error('Invalid email address: ' . $invalidEmail);
            }
        }


        //CREATE USER ID TERUS UNTUK PELAJAR
        $user = User::where('no_kp', '=', $smoku_id->no_kp)->first();
        $characters = 'abcdefghijklmn123456789!@#$%^&';
        $password_length = 12;

        // Generate the random password
        $password = '';
        for ($i = 0; $i < $password_length; $i++) {
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        if ($user === null) 
        {
            $userData = [
                'nama' => $request->nama_pelajar,
                'no_kp' => $request->no_kp,
                'email' => $request->emel,
                'tahap' => 1,
                'password' => Hash::make($password),
                'status' => 1,
            ];
   
            $user = User::create($userData);
            
            // COMMENT PROD
            $email = $request->emel;
            $no_kp = $request->no_kp;
            Mail::to($email)->send(new MailDaftarPentadbir($email,$no_kp,$password)); 
        }

        return redirect()->route('penyelaras.dashboard')->with('success', 'Permohonan pelajar telah dihantar.');
    }

    public function senaraiPermohonanBaharu()
    {
        $ipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($ipt && $ipt->id_induk != null && $ipt->id_induk == $ipt->id_institusi) {
            // user di IPT induk → boleh tengok semua anak
            $idInstitusiList = InfoIpt::where('id_induk', Auth::user()->id_institusi)
                ->pluck('id_institusi')
                ->toArray();
        } else {
            // user di IPT anak / tiada induk → tengok IPT sendiri sahaja
            $idInstitusiList = [Auth::user()->id_institusi];
        }

        $smoku = Smoku::leftJoin('permohonan', 'permohonan.smoku_id', '=', 'smoku.id')
            ->join('smoku_akademik as sa', function ($join) {
                $join->on('sa.smoku_id', '=', 'smoku.id')
                    ->where('sa.status', 1)
                    ->whereRaw("
                        CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(permohonan.no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED)
                        = sa.peringkat_pengajian
                    ");
            })
            ->leftJoin('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'sa.id_institusi')
            ->where('permohonan.status', '2')
            ->whereIn('sa.id_institusi', $idInstitusiList)
            ->orderBy('permohonan.tarikh_hantar', 'DESC')
            ->get(['smoku.*', 'permohonan.*', 'sa.*', 'bk_info_institusi.nama_institusi']);

        return view('permohonan.penyelaras_bkoku.senarai_baharu', compact('smoku'));
    }

    public function senaraiTuntutanBaharu()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        // else if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk != $infoipt ->id_institusi) {
        //     $infoiptCollection = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->get();
        // } 
        else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection for consistency
        }

        
        // Extract all `id_institusi` values (handles both single and multiple records)
        $idInstitusiList = $infoiptCollection->pluck('id_institusi');
        
        $layak = Smoku::join('permohonan', 'permohonan.smoku_id', '=', 'smoku.id')

                // akademik: hanya status=1 + match peringkat dari no_rujukan_permohonan
                ->join('smoku_akademik as sa', function ($join) {
                    $join->on('sa.smoku_id', '=', 'smoku.id')
                        ->where('sa.status', 1)
                        ->whereRaw("
                            CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(permohonan.no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED)
                            = sa.peringkat_pengajian
                        ");
                })

                ->join('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'sa.id_institusi')

                ->leftJoin('tuntutan', function ($join) {
                    $join->on('tuntutan.permohonan_id', '=', 'permohonan.id')
                        ->whereRaw('tuntutan.id = (
                            SELECT MAX(t.id)
                            FROM tuntutan t
                            WHERE t.permohonan_id = permohonan.id
                        )')
                        ->whereNull('tuntutan.data_migrate');
                })
                ->leftJoin('bk_peringkat_pengajian as bpp', 'bpp.kod_peringkat', '=', 'sa.peringkat_pengajian')

                ->whereIn('sa.id_institusi', $idInstitusiList)
                ->whereIn('permohonan.status', [6, 8])
                ->whereDate('sa.tarikh_tamat', '>', today())
                ->orderBy('permohonan.tarikh_hantar', 'DESC')

                ->select(
                    'smoku.*',
                    'permohonan.program',
                    'permohonan.id as permohonan_id',
                    'permohonan.no_rujukan_permohonan',
                    'permohonan.tarikh_hantar',
                    'tuntutan.status as tuntutan_status',
                    'sa.*',
                    'bk_info_institusi.nama_institusi',
                    'bpp.peringkat as akademik_peringkat'
                )
                ->distinct()
                ->get();


        // dd($layak);

        return view('tuntutan.penyelaras_bkoku.tuntutan_baharu', compact('layak'));
    }

    public function kemaskiniKeputusan($id)
    {   
        $permohonan = Permohonan::all()->where('smoku_id', '=', $id)->first();
        $smoku_id = $id;
        $smoku = Smoku::where('id',$id)->first(); 

        $akademik = Akademik::leftJoin('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'smoku_akademik.id_institusi')
            ->leftJoin('bk_peringkat_pengajian as bpp', 'bpp.kod_peringkat', '=', 'smoku_akademik.peringkat_pengajian')
            ->where('smoku_id', $id)
            ->where('smoku_akademik.status', 1)
            ->select(
                'smoku_akademik.*',
                'bk_info_institusi.nama_institusi as akademik_nama_institusi',
                'bpp.peringkat as akademik_peringkat'
            )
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

        // Example debug output
        // echo '<br>';
        // echo 'Tahun Lepas: ' . $previousSesi . '<br>';
        // echo 'Tahun Semasa: ' . $currentSesi . '<br>';
        // echo 'Sesi Lepas: ' . $sesiLepas . ' Kalau Sesi Lepas Tiada,Jadi Papar Sesi Semasa: ' . $sesiSemasa .'<br>';
        // echo 'Sesi Semasa: ' . $sesiSemasa . '<br>';
        // echo 'Semester Semasa: ' . $semSemasa . '<br>';
        // echo 'Total Sem: ' . $totalSemesters . '<br>';
        // echo 'Tarikh Tamat: ' . $tarikhTamat . '<br>';
        
        // dd('sini');

        if ($permohonan) 
        {
            $peperiksaan = Peperiksaan::where('permohonan_id', $permohonan->id)->get();
            $result = Peperiksaan::where('permohonan_id', $permohonan->id)
									->where('sesi', $previousSesi)
                                    ->where('semester', $sesiLepas)
									->first();

            return view('tuntutan.penyelaras_bkoku.kemaskini_keputusan_peperiksaan', compact('peperiksaan','smoku_id','permohonan','previousSesi','sesiLepas','sesiSemasa','result','smoku','akademik'));
        } 
        else 
        {
            return redirect()->route('senarai.bkoku.tuntutanBaharu')->with('permohonan', 'Sila hantar permohonan terlebih dahulu.');
        }
    }

    private function dokumenUploadRules(): array
    {
        return ['bail', 'nullable', 'file', 'max:2048', function ($attribute, $file, $fail) {
            $extension = strtolower($file->getClientOriginalExtension());
            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
            $validType = in_array($extension, $allowedExtensions, true)
                && Validator::make(['dokumen' => $file], ['dokumen' => 'mimes:pdf,jpg,jpeg,png'])->passes();

            // Some PDFs have leading whitespace and are detected as generic binary files.
            if ($extension === 'pdf' && in_array($file->getMimeType(), ['application/pdf', 'application/octet-stream'], true)) {
                $validType = false;
                $handle = fopen($file->getRealPath(), 'rb');
                if ($handle !== false) {
                    $header = fread($handle, 1024);
                    fseek($handle, max(0, $file->getSize() - 1024));
                    $trailer = stream_get_contents($handle);
                    fclose($handle);

                    $validType = preg_match('/\A(?:\xEF\xBB\xBF)?[\x00\t\n\f\r ]*%PDF-[12]\.\d\b/', $header) === 1
                        && preg_match('/%%EOF\s*\z/', $trailer) === 1;
                }
            }

            if (!$validType) {
                $fail('Fail :attribute mesti dalam format PDF, JPG, JPEG atau PNG yang sah.');
            }
        }];
    }

    public function hantarKeputusanPeperiksaan(Request $request, $id)
    {
        $request->validate(
            ['kepPeperiksaan' => $this->dokumenUploadRules()],
            ['kepPeperiksaan.max' => 'Saiz fail :attribute tidak boleh melebihi 2 MB.'],
            ['kepPeperiksaan' => 'Salinan Keputusan Peperiksaan']
        );

        $permohonan = Permohonan::where('smoku_id', '=', $id)->orderBy('id', 'desc')->first();
        $smoku_id = Smoku::where('id',$id)->first();
        //simpan dalam table peperiksaan
        $kepPeperiksaan=$request->kepPeperiksaan;

        if ($request->hasFile('kepPeperiksaan')) {
            $kepPeperiksaan = $request->file('kepPeperiksaan');
            $extension = strtolower($kepPeperiksaan->getClientOriginalExtension());
            $uniqueFilename = Str::uuid()->toString() . '.' . $extension;

            // Move the uploaded file
            $kepPeperiksaan->move('assets/dokumen/peperiksaan', $uniqueFilename);
        } else {
            // Set a default value if no file is uploaded
            $uniqueFilename = null;
        }

        $cgpa = $request->cgpa;
            if($cgpa >= 0.0 && $cgpa < 2.0){
                $pengesahan = 1;
                $catatan = "Pelajar telah menghantar keputusan peperiksaan semester lepas. Keputusan tersebut perlu pengesahan daripada Sekretariat KPT sebelum tuntutan dapat dikemukakan.";
                
                if (!empty(trim($smoku_id->email))) 
                {       
                    // Mail::to($emailmain)->cc($smoku_id->email)->send(new PengesahanCGPA($catatan)); 
                    Mail::to($smoku_id->email)->send(new PengesahanCGPA($catatan)); 

                } 
               
            }else{
                $pengesahan = null;
            }

        // Save the peperiksaan record
        $data = new peperiksaan();
        $data->permohonan_id = $permohonan->id;
        $data->sesi = $request->sesi;
        $data->semester = $request->semester;
        $data->cgpa = $request->cgpa;
        $data->pengesahan_rendah=$pengesahan;
        $data->kepPeperiksaan = $uniqueFilename;
        $data->save();

        return redirect()->route('senarai.bkoku.tuntutanBaharu')->with('message', 'Keputusan peperiksaan pelajar telah disimpan.');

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

    //TK GUNA DAH
    public function tuntutanBaharu($id)
    {   
        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id',$id)->first();

        $smoku_id = $id;
        $akademik = Akademik::where('smoku_id',$id)
            ->where('smoku_akademik.status', 1)
            ->first();
        $smoku = Smoku::where('id',$id)->first();    

        // against missing akademik
        if (!$akademik) {
            return back()->with('error', 'Maklumat akademik pelajar tidak ditemui.');
        }

        $maxLimitRow = DB::table('bk_jumlah_tuntutan')
            ->where('program','BKOKU')
            ->where('jenis', 'Yuran')
            ->first();    

        $limitWangSakuRow = DB::table('bk_jumlah_tuntutan')
            ->where('program','BKOKU')
            ->where('jenis', 'Wang Saku')
            ->first();    

        $maxLimit = $maxLimitRow->jumlah ?? 0;  
        $limitWangSaku = $limitWangSakuRow->jumlah ?? 0;


        if ($permohonan && $permohonan->status == 6 || $permohonan->status == 7 || $permohonan->status == 8) {  

            $bilSem = ($akademik->bil_bulan_per_sem == 6) ? 2 : 3;
            $totalSemesters = $akademik->tempoh_pengajian * $bilSem;
            $currentDate = Carbon::now();

            $tarikhMula = Carbon::parse($akademik->tarikh_mula);
            $tarikhTamat = Carbon::parse($akademik->tarikh_tamat);

            $bulanMula  = $tarikhMula->format('n');
            $isSpecialStart = in_array($bulanMula, [1, 3]);

            // Initialize tahun sesi
            $tahunSesi = $isSpecialStart ? $tarikhMula->year - 1 : $tarikhMula->year;
            $sesiMula = $tahunSesi . '/' . ($tahunSesi + 1);

            // Define semester pattern
            if (in_array($bulanMula, [1, 3])) {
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

            // Example debug output
            // echo '<br>';
            // echo 'Tahun Lepas: ' . $previousSesi . '<br>';
            // echo 'Tahun Semasa: ' . $currentSesi . '<br>';
            // echo 'Sesi Lepas: ' . $sesiLepas . '<br>';
            // echo 'Sesi Semasa: ' . $sesiSemasa . '<br>';
            // echo 'Semester Semasa: ' . $semSemasa . '<br>';
            // dd('sini');

            $tuntutan = Tuntutan::where('smoku_id', $id)
                ->where('permohonan_id', $permohonan->id)
                ->whereNotIn('status', [6,8])
                // ->where('sesi', $sesiSemasa)
                // ->where('semester', $semSemasa)
                ->whereNull('data_migrate')
                ->orderBy('tuntutan.id', 'desc')
                ->first(['tuntutan.*']);

            //semak keputusan    
            if ($currentDate <= $semesterEndDate ) {
                if($currentSesi != $previousSesi){
                    // semak dah upload result ke belum
                    $result = Peperiksaan::where('permohonan_id', $permohonan->id)
                    ->where('sesi', $previousSesi)
                    ->where('semester', $sesiLepas)
                    ->first();
                    if(!$result && !$tuntutan){
                        return redirect()->route('bkoku.kemaskini.keputusan', ['id' => $id])->with('error', 'Sila kemaskini keputusan peperiksaan semester lepas terlebih dahulu.');
                    }elseif($result && $result->pengesahan_rendah== 1){
                        return back()->with('sem', 'Keputusan peperiksaan dalam semakan.');

                    }
                    
                }
                   
            }
            else
            {
                return back()->with('sem', 'Tamat pengajian.');
            }
            
       
            if (($currentSesi === $akademik->sesi) || $previousSesi === null) {
            

                if (!$tuntutan || $tuntutan->status == 1) {
                    if ($semSemasa == $semLepas){
                        $wang_saku = 0.00;
                    }

                    //nak tahu baki sesi semasa permohonan lepas
                    $baki_total = $permohonan->baki_dibayar ?? $maxLimit;
                    //  dd($baki_total);
                }
                else{
                    // dd('sini');
                    $ada = DB::table('tuntutan')
                        ->where('permohonan_id', $tuntutan->permohonan_id)
                        ->orderBy('id', 'desc')
                        ->first();

                    if($ada -> sesi ==  null){
                        $baki_total = $maxLimit;	
                    }else{
                        $jumlah_tuntut = DB::table('tuntutan')
                        ->where('permohonan_id', $tuntutan->permohonan_id)
                        ->where('status','!=', 9)
                        ->get();
                        $sum = $jumlah_tuntut->sum('jumlah');	
                        
                        // $baki_total = $permohonan->baki_dibayar - $sum;	
                        $baki_total = $maxLimit - $sum;	
                    }
                    
                    // dd($baki_total);
                }	
            }
            else {

                
                if ($permohonan->yuran == null && $permohonan->wang_saku == '1') {
                    if($semSemasa != $semLepas && $semSemasa != $akademik->sem_semasa){
                        $baki_total = $limitWangSaku * $akademik->bil_bulan_per_sem; 
                    }
                    else {
                        $baki_total = '0'; 
                    }
                }
                else {
                    $baki_total = $maxLimit;
                    
                }
            }
            
            
            if ($tuntutan && ($tuntutan->status == 1 || $tuntutan->status == 2 || $tuntutan->status == 5)) 
            {
                $tuntutan_item = TuntutanItem::where('tuntutan_id', $tuntutan->id)->get();
            } 
            // else if ($tuntutan && $tuntutan->status != 8 && $tuntutan->status != 9)
            // {
            //     // return back()->with('sem', 'Tuntutan pelajar masih dalam semakan.');
            //     $tuntutan_item = TuntutanItem::where('tuntutan_id', $tuntutan->id)->get();                           

            //     // dd($tuntutan);
            // }
            else if ($tuntutan && ($tuntutan->status == 3 || $tuntutan->status == 4))
            {
                return back()->with('sem', 'Tuntutan pelajar masih dalam semakan.');
            }
            else 
            {
                $tuntutan_item = collect(); // An empty collection
            }

            return view('tuntutan.penyelaras_bkoku.borang_tuntutan', compact('permohonan','tuntutan','tuntutan_item','akademik','smoku_id','sesiSemasa','semSemasa','baki_total','maxLimit','smoku'));
            
        } 
        else if ($permohonan && $permohonan->status !=6) {

            return redirect()->route('dashboard')->with('permohonan', 'Permohonan pelajar masih dalam semakan.');
        } 
        else {

            return redirect()->route('dashboard')->with('permohonan', 'Sila hantar permohonan terlebih dahulu.');
        }
        
    }
    //TK GUNA DAH
    public function simpanTuntutan(Request $request, $id)
    {   
        $resitRules = 'nullable|file|mimes:pdf,jpg,jpeg,png';
        $request->validate([
            'resit' => 'sometimes|array',
            'resit.*' => $resitRules,
        ]);

        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', $id)->first();
        $no_rujukan_permohonan = $permohonan->no_rujukan_permohonan;

        $tuntutan = Tuntutan::orderBy('id', 'desc')->where('smoku_id', '=', $id)->first();

        if(!$tuntutan || $tuntutan->status == 6 || $tuntutan->status == 8 || $tuntutan->status == 9){
            
            $biltuntutan = Tuntutan::where('smoku_id', '=', $id)
                ->where('permohonan_id', '=', $permohonan->id)
                ->groupBy('no_rujukan_tuntutan')
                ->selectRaw('no_rujukan_tuntutan, count(id) AS bilangan') 
                ->get();
            $bil = $biltuntutan->count();

            $running_num =  $bil + 1; //sebab nak guna satu id je  
            $no_rujukan_tuntutan =  $no_rujukan_permohonan.'/'.$running_num;   

        } 
        else {
            $no_rujukan_tuntutan = $tuntutan->no_rujukan_tuntutan;
        }

        //simpan dalam table tuntutan
        $tuntutan = Tuntutan::where('smoku_id', $id)
            ->where('permohonan_id', $permohonan->id)
            ->where('sesi', $request->sesi)
            ->where('semester', $request->semester)
            ->first();

        if ($tuntutan) {
            // Case: same sesi + semester found
            if (in_array($tuntutan->status, [1, 2, 5])) {
                // update existing
                $updateData = [
                    'no_rujukan_tuntutan' => $no_rujukan_tuntutan,
                    'yuran' => '1',
                ];

                if ($tuntutan->status != '5') {
                    $updateData['status'] = '1';
                }

                $tuntutan->update($updateData);
            } else {
                // status not in 1,2,5 → cannot update
                return back()->with('sem', 'Tuntutan telah dituntut untuk semester ini.');
            }
        } else {
            // Case: sesi + semester not found → create new
            $tuntutan = Tuntutan::create([
                'smoku_id' => $id,
                'permohonan_id' => $permohonan->id,
                'no_rujukan_tuntutan' => $no_rujukan_tuntutan,
                'sesi' => $request->sesi,
                'semester' => $request->semester,
                'yuran' => '1',
                'status' => '1',
            ]);
        }

        //simpan dalam table tuntutan_item
        $tuntutan = Tuntutan::orderBy('id', 'desc')
            ->where('smoku_id', '=', $id)
            ->where('permohonan_id', '=', $permohonan->id)
            ->first();

        $resit = $request->resit;

        // Check if $request->resit is not null before iterating
        if ($resit !== null && is_array($resit) && isset($resit[0]) && $resit[0] !== null) {
            foreach ($resit as $resitItem) {
                $extension = strtolower($resitItem->getClientOriginalExtension());
                $uniqueFilename = Str::uuid()->toString() . '.' . $extension;

                $resitItem->move('assets/dokumen/tuntutan', $uniqueFilename);

                // Create an array with all data
                $data = [
                    'tuntutan_id' => $tuntutan->id,
                    'jenis_yuran' => $request->jenis_yuran,
                    'no_resit' => $request->no_resit,
                    'nota_resit' => $request->nota_resit,
                    'amaun' => $request->amaun_yuran,
                    'resit' => $uniqueFilename,
                ];

                // Update or create the record
                TuntutanItem::updateOrCreate(
                    [
                        'tuntutan_id' => $tuntutan->id,
                        'jenis_yuran' => $request->jenis_yuran,
                    ],
                    $data
                );

            }
        } else {
            // If $request->resit is null, update other data without updating resit
            TuntutanItem::updateOrCreate(
                [
                    'tuntutan_id' => $tuntutan->id,
                    'jenis_yuran' => $request->jenis_yuran,
                ],
                [
                    'no_resit' => $request->no_resit,
                    'nota_resit' => $request->nota_resit,
                    'amaun' => $request->amaun_yuran,
                ]
            );
        }

            
        //simpan dalam table sejarah_tuntutan
        $sejarahtuntutan = SejarahTuntutan::updateOrCreate(
            ['tuntutan_id' => $tuntutan->id], // syarat
            [
                'smoku_id' => $id,
                'status'   => '1',
            ]
        );
            
        return redirect()->route('bkoku.tuntutan.baharu', [$id])->with('message', 'Simpan.');
    }

    public function hantarTuntutan(Request $request, $id)
    {
        $request->validate([
            'sesi' => 'required|string',
            'semester' => 'required|integer',
            'amaun_wang_saku' => 'required|numeric|min:0',
        ]);

        $akademik = Akademik::join('bk_info_institusi','bk_info_institusi.id_institusi','=','smoku_akademik.id_institusi')
        ->where('smoku_id',$id)
        ->where('status',1)
        ->first();

        $peringkat_pengajian = $akademik->peringkat_pengajian;
        $permohonan = Permohonan::where('smoku_id', $id)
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

        if ($permohonan) {
            
            $no_rujukan_permohonan = $permohonan->no_rujukan_permohonan;

            // Semak tuntutan terakhir untuk permohonan semasa sahaja
            $tuntutan_akhir = Tuntutan::where('smoku_id', $id)
                ->where('permohonan_id', $permohonan->id)
                ->orderByDesc('id')
                ->first();

            $sesiTuntutan = $request->sesi;
            $semesterTuntutan = $request->semester;

            if ($tuntutan_akhir && (string) $tuntutan_akhir->status === '2') {
                return redirect()->route('bkoku.sejarah.tuntutan')->with('sem', 'Tuntutan pelajar telah dihantar.');
            }

            if ($tuntutan_akhir && (string) $tuntutan_akhir->status === '5') {
                $sesiTuntutan = $tuntutan_akhir->sesi;
                $semesterTuntutan = $tuntutan_akhir->semester;
            }

            if (!$tuntutan_akhir || ($tuntutan_akhir && in_array($tuntutan_akhir->status, [6, 8, 9]))) {
                $biltuntutan = Tuntutan::where('smoku_id', $id)
                    ->where('permohonan_id', $permohonan->id)
                    ->groupBy('no_rujukan_tuntutan')
                    ->selectRaw('no_rujukan_tuntutan, count(id) AS bilangan')
                    ->get();

                $bil = $biltuntutan->count();
                $running_num = $bil + 1;
                $no_rujukan_tuntutan = $no_rujukan_permohonan . '/' . $running_num;
            } else {
                $no_rujukan_tuntutan = $tuntutan_akhir->no_rujukan_tuntutan;
            }

            // --- Cari rekod sedia ada (kalau ada)
            $tuntutan = [
                'smoku_id' => $id,
                'permohonan_id' => $permohonan->id,
                'no_rujukan_tuntutan' => $no_rujukan_tuntutan,
                'sesi' => $sesiTuntutan,
            ];

            $existing = Tuntutan::where($tuntutan)->orderByDesc('id')->first();

            // Semak sama ada sebelum ini status = 5 (dikembalikan)
            $wasReturned = $existing && $existing->status === '5';

            // --- Data untuk dikemas kini / cipta
            $updateData = [
                'semester' => $semesterTuntutan,
                'wang_saku' => '1',
                'amaun_wang_saku' => $request->amaun_wang_saku,
                'jumlah' => $request->amaun_wang_saku,
                'status' => '2',
            ];

            // Tambah tarikh_hantar hanya jika status sebelum ini bukan 5
            if (! $wasReturned) {
                $updateData['tarikh_hantar'] = now()->format('Y-m-d');
            }

            // --- Cipta atau kemas kini rekod
            $tuntutan = Tuntutan::updateOrCreate($tuntutan, $updateData);

        }


        // Rekod sejarah tuntutan
        SejarahTuntutan::create([
            'tuntutan_id' => $tuntutan->id,
            'smoku_id' => $id,
            'status' => '2',
            'dilaksanakan_oleh' => Auth::id(),
        ]);

        // === Emel Pemberitahuan ===

        // Emel kepada pelajar
        $pelajar = Smoku::find($id);
        $cc_pelajar = $pelajar?->email;

        // Emel kepada penyelaras
        $penyelaras = User::where('no_kp', Auth::user()->no_kp)->first();
        $emel_penyelaras = $penyelaras?->email;

        if ($emel_penyelaras && $cc_pelajar) {
            $catatan = "Tuntutan";
            $emel = EmelKemaskini::where('emel_id', 14)->first();

            Mail::to($emel_penyelaras)
                ->cc($cc_pelajar)
                ->send(new TuntutanHantar($catatan, $emel));
        }
        
        return redirect()->route('senarai.bkoku.tuntutanBaharu')->with('message', 'Tuntutan pelajar telah di hantar.');
    }

    public function sejarahTuntutan()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        // else if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk != $infoipt ->id_institusi) {
        //     $infoiptCollection = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->get();
        // } 
        else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection for consistency
        }
        
        // Extract all `id_institusi` values (handles both single and multiple records)
        $idInstitusiList = $infoiptCollection->pluck('id_institusi');

        $tuntutan = Tuntutan::join('permohonan', 'permohonan.id', '=', 'tuntutan.permohonan_id')
            ->join('smoku_akademik as sa', function ($join) {
                $join->on('sa.smoku_id', '=', 'permohonan.smoku_id')
                    ->whereRaw("
                        CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(permohonan.no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED)
                        = sa.peringkat_pengajian
                    ");
            })
            ->leftJoin('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'sa.id_institusi')
            ->leftJoin('bk_peringkat_pengajian as bpp', 'bpp.kod_peringkat', '=', 'sa.peringkat_pengajian')
            ->whereIn('sa.id_institusi', $idInstitusiList)
            ->whereRaw('tuntutan.id = (
                SELECT MAX(t.id)
                FROM tuntutan t
                WHERE t.permohonan_id = permohonan.id
            )')
            ->select(
                'tuntutan.*',
                'bk_info_institusi.nama_institusi as akademik_nama_institusi',
                'bpp.peringkat as akademik_peringkat',
                'sa.nama_kursus as akademik_nama_kursus'
            )
            ->orderBy('tuntutan.id', 'DESC')
            ->get();

        return view('tuntutan.penyelaras_bkoku.sejarah_tuntutan',compact('tuntutan'));
    }

    public function rekodTuntutan($id)
    {
        $tuntutan = Tuntutan::where('id', $id)->first();
        $permohonan = Permohonan::where('id', $tuntutan->permohonan_id)->first();
        $smoku_id = $tuntutan->smoku_id;
        $smoku = Smoku::where('id', $smoku_id)->first();
        $akademik = Akademik::where('smoku_id', $smoku_id)->first();
        $sejarah_t = SejarahTuntutan::where('tuntutan_id', $id)->where('status', '!=','4')->orderBy('created_at', 'desc')->get();
        return view('tuntutan.penyelaras_bkoku.rekod_tuntutan',compact('tuntutan','akademik','smoku','sejarah_t','permohonan'));
    }

    public function paparRekodTuntutan($id)
    {
        $sejarah_t = SejarahTuntutan::where('id', $id)->first();
        $tuntutan_item = TuntutanItem::where('tuntutan_id', $sejarah_t->tuntutan_id)->get();
        $tuntutan = Tuntutan::where('id', $sejarah_t->tuntutan_id)->first();
        $permohonan = Permohonan::where('id', $tuntutan->permohonan_id)->first();
        $smoku_id = $tuntutan->smoku_id;
        $smoku = Smoku::where('id', $smoku_id)->first();
        $akademik = Akademik::where('smoku_id', $smoku_id)->first();
    
        return view('tuntutan.penyelaras_bkoku.papar_tuntutan',compact('permohonan','tuntutan','tuntutan_item','smoku','akademik','sejarah_t'));
    }

    public function keputusanPeperiksaan($id)
    {
        $permohonan = Permohonan::where('smoku_id', $id)->first();
        $akademik = Akademik::where('smoku_id', $id)->first();
        $peperiksaan = Peperiksaan::where('permohonan_id', $permohonan->id)->get();

        return view('tuntutan.penyelaras_bkoku.keputusan_peperiksaan',compact('akademik','permohonan','peperiksaan'));
    }

    public function paparRekodSaringanTuntutan($id)
    {
        $sejarah_t = SejarahTuntutan::where('id', $id)->first();
        $tuntutan = Tuntutan::where('id', $sejarah_t->tuntutan_id)->first();
        $permohonan = Permohonan::where('id', $tuntutan->permohonan_id)->first();
        $saringan = SaringanTuntutan::where('tuntutan_id', $sejarah_t->tuntutan_id)->first();
        $tuntutan_item = TuntutanItem::where('tuntutan_id', $sejarah_t->tuntutan_id)->get();
        $smoku_id = $tuntutan->smoku_id;
        $smoku = Smoku::where('id', $smoku_id)->first();

        $rujukan = explode("/", $tuntutan->no_rujukan_tuntutan);
        $peringkat = $rujukan[1];
        $no_tuntutan = $rujukan[3];

        $tuntutan_sebelum = Tuntutan::where('permohonan_id',$tuntutan->permohonan_id)
        ->where('status', '8')
        ->where('id', '<', $sejarah_t->tuntutan_id)
        ->orderBy('id','desc')->first();

        if($tuntutan_sebelum!=null){
            $sesi_sebelum = $tuntutan_sebelum->sesi;
        }
        else{
            $sesi_sebelum = null;
        }

        $baki_terdahulu = 0;
        $sama_semester = false;
        if($no_tuntutan == 1){
            $baki_terdahulu = $permohonan->baki_dibayar;
            if ($baki_terdahulu == null){
                $j_tuntutan = JumlahTuntutan::where('jenis',"Yuran")->first();
                $baki_terdahulu = $j_tuntutan->jumlah;
            }
        }
        elseif ($tuntutan_sebelum==null){
            $baki_terdahulu = $permohonan->baki_dibayar;
        }
        elseif($tuntutan->sesi == $sesi_sebelum){
            $baki_terdahulu = $tuntutan_sebelum->baki_dibayar;
            if ($tuntutan_sebelum->semester != $tuntutan->semester){
                $sama_semester = true;
            }
        }
        elseif($tuntutan->sesi != $sesi_sebelum){
            $j_tuntutan = JumlahTuntutan::where('jenis',"Yuran")->first();
            $baki_terdahulu = $j_tuntutan->jumlah;
        }

        // dd($baki_terdahulu);


        $akademik = Akademik::where('smoku_id', $smoku_id)->first();
        return view('tuntutan.penyelaras_bkoku.papar_saringan',compact('sama_semester','baki_terdahulu','permohonan','tuntutan','tuntutan_item','smoku','akademik','sejarah_t','saringan'));
    }

    public function sejarahPermohonan()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        // else if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk != $infoipt ->id_institusi) {
        //     $infoiptCollection = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->get();
        // } 
        else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection for consistency
        }
        
        // Extract all `id_institusi` values (handles both single and multiple records)
        $idInstitusiList = $infoiptCollection->pluck('id_institusi');
        
        $permohonan = Permohonan::leftJoin('smoku_akademik as sa', function ($join) {
            $join->on('sa.id', '=', DB::raw("(
                SELECT sa2.id
                FROM smoku_akademik sa2
                WHERE sa2.smoku_id = permohonan.smoku_id
                AND sa2.peringkat_pengajian =
                    CAST(NULLIF(SUBSTRING_INDEX(SUBSTRING_INDEX(permohonan.no_rujukan_permohonan,'/',2),'/',-1), '') AS UNSIGNED)
                ORDER BY sa2.id DESC
                LIMIT 1
            )"));
        })
        ->leftJoin('bk_info_institusi', 'bk_info_institusi.id_institusi', '=', 'sa.id_institusi')
        ->leftJoin('bk_peringkat_pengajian as bpp', 'bpp.kod_peringkat', '=', 'sa.peringkat_pengajian')
        ->whereIn('sa.id_institusi', $idInstitusiList)
        ->select(
            'permohonan.*',
            'sa.peringkat_pengajian',
            'sa.id_institusi',
            'bk_info_institusi.nama_institusi as akademik_nama_institusi',
            'bpp.peringkat as akademik_peringkat',
            'sa.nama_kursus as akademik_nama_kursus'
        )
        ->orderBy('permohonan.tarikh_hantar', 'DESC')
        ->get();

        return view('permohonan.penyelaras_bkoku.sejarah_permohonan',compact('permohonan'));
    }

    public function deletePermohonan($id)
    {
        $smoku_id = Smoku::where('id', $id)->first();
        $permohonan = DB::table('permohonan')->orderBy('id', 'asc')
            ->where('smoku_id', $smoku_id->id)->first();

        DB::table('smoku_butiran_pelajar')->where('smoku_id',$smoku_id->id)->delete();
        DB::table('smoku_waris')->where('smoku_id',$smoku_id->id)->delete();
        DB::table('smoku_akademik')->where('smoku_id',$smoku_id->id)->where('status',1)
        ->update([

            'no_pendaftaran_pelajar' => NULL,
            'sesi' => NULL,
            'tarikh_mula' => NULL,
            'tarikh_tamat' => NULL,
            'sem_semasa' => NULL,
            'tempoh_pengajian' => NULL,
            'bil_bulan_per_sem' => NULL,
            'mod' => NULL,
            'sumber_biaya' => NULL,
            'sumber_lain' => NULL,
            'nama_penaja' => NULL,
            'penaja_lain' => NULL,

        ]);

        if ($permohonan) {

            DB::table('permohonan')->where('id',$permohonan->id)->delete(); //delete permohonan
            DB::table('permohonan_dokumen')->where('permohonan_id',$permohonan->id)->delete();
            DB::table('sejarah_permohonan')->where('permohonan_id',$permohonan->id)->delete();
        } 
        
        return redirect()->route('bkoku.sejarah.permohonan');
    }

    public function batalPermohonan($id)
    {
        DB::table('permohonan')->orderBy('id', 'asc')->where('smoku_id',$id)
            ->update([
                'status' => 9
            ]);
        $permohonan_id = Permohonan::orderBy('id', 'desc')->where('smoku_id',$id)->first();
        SejarahPermohonan::create([
            'smoku_id' => $id,
            'permohonan_id' => $permohonan_id->id,
            'status' => 9
        ]);
  
        return redirect()->route('bkoku.sejarah.permohonan')->with('success', 'Permohonan telah dibatalkan.');      
    }

    public function rekodPermohonan($id)
    {
        $permohonan = Permohonan::where('id', $id)->first();
        $smoku_id = $permohonan->smoku_id;
        $smoku = Smoku::where('id', $smoku_id)->first();
        $akademik = Akademik::where('smoku_id', $smoku_id)->first();
        $sejarah_p = SejarahPermohonan::where('permohonan_id', $id)->orderBy('created_at', 'desc')->get();
        return view('permohonan.penyelaras_bkoku.rekod_permohonan',compact('permohonan','akademik','smoku','sejarah_p'));
    }

    public function paparRekodPermohonan($id)
    {
        $sejarah_p = SejarahPermohonan::where('id', $id)->first();
        $permohonan = Permohonan::where('id', $sejarah_p->permohonan_id)->first();
        $smoku_id = $permohonan->smoku_id;
        $smoku = Smoku::where('id', $smoku_id)->first();
        $akademik = Akademik::where('smoku_id', $smoku_id)->first();
        return view('permohonan.penyelaras_bkoku.papar_permohonan',compact('permohonan','smoku','akademik','sejarah_p'));
    }

    public function paparRekodSaringan($id)
    {
        $sejarah_p = SejarahPermohonan::where('id', $id)->first();
        $permohonan = Permohonan::where('id', $sejarah_p->permohonan_id)->first();
        $smoku_id = $permohonan->smoku_id;
        $smoku = Smoku::where('id', $smoku_id)->first();
        $catatan = Saringan::where('permohonan_id', $sejarah_p->permohonan_id)->first();
        $akademik = Akademik::where('smoku_id', $smoku_id)->first();
        return view('permohonan.penyelaras_bkoku.papar_saringan',compact('permohonan','catatan','smoku','akademik','sejarah_p'));
    }

    public function paparRekodKelulusan($id)
    {
        $sejarah_p = SejarahPermohonan::where('id', $id)->first();
        $permohonan = Permohonan::where('id', $sejarah_p->permohonan_id)->first();
        $smoku_id = $permohonan->smoku_id;
        $smoku = Smoku::where('id', $smoku_id)->first();
        $kelulusan = Kelulusan::where('permohonan_id', $sejarah_p->permohonan_id)->first();
        return view('permohonan.penyelaras_bkoku.papar_kelulusan',compact('permohonan','kelulusan','smoku','sejarah_p'));
    }

    //DOKUMEN SPBB
    public function muatTurunBorangSPBB()
    {   
        $user = auth()->user();
        $institusiId = $user->id_institusi;
        
        // Get documents for the user's 'institusi_id' and 'no_rujukan' ending in '/1'
        // $dokumen = DokumenESP::where('institusi_id', $institusiId)
        //     ->where('no_rujukan', 'like', '%/1')
        //     ->orderBy('created_at', 'desc')
        //     ->get(); 
        
        return view('spbb.penyelaras.muat_turun_dokumen', compact('institusiId'));
    }

    public function muatTurunDokumenSPBB1()
    {
        return Excel::download(new DokumenSPPB1, 'SPBB1-BKOKU.xlsx');
    }

    public function muatTurunDokumenSPBB1a()
    {
        return Excel::download(new DokumenSPPB1a, 'SPBB1a-BKOKU.xlsx');
    }

    public function muatTurunDokumenSPBB2()
    {
        return Excel::download(new DokumenSPBB2, 'SPBB2-BKOKU.xlsx');
    }

    public function muatTurunDokumenSPBB2a()
    {
        return Excel::download(new DokumenSPBB2a, 'SPBB2a-BKOKU.xlsx');
    }

    public function muatTurunDokumenSPBB3()
    {
        return Excel::download(new DokumenSPBB3, 'SPBB3-BKOKU.xlsx');
    }

    public function muatNaikBorangSPBB(Request $request)
    {   
        $user = auth()->user();
        $institusiId = $user->id_institusi;
        $sesiSalurList = SesiSalur::orderByDesc('id')->get();
        $selectedSesiSalur = $request->filled('sesi_salur_id')
            ? $sesiSalurList->firstWhere('id', (int) $request->sesi_salur_id)
            : $sesiSalurList->first();

        if (!$selectedSesiSalur) {
            $selectedSesiSalur = $sesiSalurList->first();
        }
        
        $dokumen = DokumenESP::where('institusi_id', $institusiId)
            ->when($selectedSesiSalur, function ($query) use ($selectedSesiSalur) {
                $query->where('sesi_salur_id', $selectedSesiSalur->id);
            })
            ->when(!$selectedSesiSalur, function ($query) {
                $query->whereRaw('1 = 0');
            })
            ->orderByDesc('id')
            ->get();

        return view('spbb.penyelaras.muat_naik_dokumen', compact('institusiId','dokumen','sesiSalurList','selectedSesiSalur'));
    }

    public function hantarBorangSPBB(Request $request)
    {
        $user = auth()->user();
        $institusiId = $user->id_institusi;
        $currentYear = Carbon::now()->year;
        $sesiSalur = SesiSalur::find($request->sesi_salur_id);

        if (!$sesiSalur) {
            return redirect()->back()
                ->withErrors(['sesi_salur_id' => 'Sila pilih sesi salur.'])
                ->withInput();
        }

        $existingRecord = DokumenESP::where('institusi_id', $institusiId)
            ->where('sesi_salur_id', $sesiSalur->id)
            ->orderByDesc('id')
            ->first();

        // Validation rules
        $rules = [
            'sesi_salur_id' => 'required|exists:bk_sesi_salur,id',
            'dokumen1.*' => 'sometimes|nullable|file|mimes:pdf,xls,xlsx|mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet|max:8192',
            'dokumen1a.*' => 'sometimes|nullable|file|mimes:pdf,xls,xlsx|mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet|max:8192',
            'dokumen2.*' => 'sometimes|nullable|file|mimes:pdf,xls,xlsx|mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet|max:8192',
            'dokumen2a.*' => 'sometimes|nullable|file|mimes:pdf,xls,xlsx|mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet|max:8192',
            'dokumen3.*' => 'sometimes|nullable|file|mimes:pdf,xls,xlsx|mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet|max:8192',
            'dokumen4.*' => 'sometimes|nullable|file|mimes:pdf,xls,xlsx|mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet|max:8192',
        ];

        $customMessages = [
            'sesi_salur_id.required' => 'Sila pilih sesi salur.',
            'sesi_salur_id.exists' => 'Sesi salur tidak sah.',
            'mimes' => 'Format fail bagi :attribute mestilah pdf, xls, atau xlsx sahaja.',
            'mimetypes' => 'Format fail bagi :attribute mestilah pdf, xls, atau xlsx sahaja.',
            'max' => 'Saiz maksimum bagi :attribute adalah 8 MB.',
        ];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if (!$existingRecord) {
            // Create new record and increment number for institusi.
            $lastRecordOverall = DokumenESP::where('institusi_id', $institusiId)
                ->whereYear('created_at', $currentYear)
                ->orderByDesc('id')
                ->first();

            if ($lastRecordOverall && preg_match('/\/(\d+)$/', $lastRecordOverall->no_rujukan, $matches)) {
                $nextNumber = intval($matches[1]) + 1;
            } else {
                $nextNumber = 1;
            }

            $noRujukan = "{$institusiId}/{$currentYear}/{$nextNumber}";

            $dokumenESP = new DokumenESP();
            $dokumenESP->user_id = $user->id;
            $dokumenESP->institusi_id = $institusiId;
            $dokumenESP->no_rujukan = $noRujukan;
            $dokumenESP->sesi_salur_id = $sesiSalur->id;
        } else {
            // Update only the record for the current sesi salur.
            $dokumenESP = $existingRecord;
        }

        $uploadedItems = [];

        // Helper function to handle file upload
        $processFile = function ($inputName, $folder, $label, $oldFile = null) use ($request, &$uploadedItems) {
            $file = $request->file($inputName)[0] ?? null;
            if ($file && $file->isValid()) {
                $extension = strtolower($file->getClientOriginalExtension());
                $filename = Str::uuid()->toString() . '.' . $extension;
                $destination = public_path("assets/dokumen/{$folder}");

                if (!is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }

                $file->move($destination, $filename);
                $uploadedItems[] = $label;
                return $filename;
            }
            return $oldFile; // keep old if no new file
        };

        // Only replace if uploaded, else keep old
        $dokumenESP->dokumen1 = $processFile('dokumen1', 'sppb_1', 'SPBB 1', $dokumenESP->dokumen1);
        $dokumenESP->dokumen1a = $processFile('dokumen1a', 'sppb_1a', 'SPBB 1a', $dokumenESP->dokumen1a);
        $dokumenESP->dokumen2 = $processFile('dokumen2', 'sppb_2', 'SPBB 2', $dokumenESP->dokumen2);
        $dokumenESP->dokumen2a = $processFile('dokumen2a', 'sppb_2a', 'SPBB 2a', $dokumenESP->dokumen2a);
        $dokumenESP->dokumen3 = $processFile('dokumen3', 'sppb_3', 'SPBB 3', $dokumenESP->dokumen3);
        $dokumenESP->dokumen4 = $processFile('dokumen4', 'sppb_4', 'Surat Iringan Universiti', $dokumenESP->dokumen4);

        $dokumenESP->save();

        if (!empty($uploadedItems)) {
            $message = count($uploadedItems) === 1
                ? $uploadedItems[0] . ' telah berjaya dikemaskini.'
                : implode(', ', $uploadedItems) . ' telah berjaya dikemaskini.';

            return redirect()->route('penyelaras.muat-naik.SPBB', ['sesi_salur_id' => $sesiSalur->id])
                ->with('sesi_salur_id', $sesiSalur->id)
                ->with('success', $message);
        } else {
            return redirect()->route('penyelaras.muat-naik.SPBB', ['sesi_salur_id' => $sesiSalur->id]);
        }

    }

    //PENYALURAN - MAKLUMAT LEJAR
    public function maklumatLejar()
    {   
        $user = auth()->user();
        $institusiId = $user->id_institusi;
        
        // Get documents for the user's 'institusi_id' and 'no_rujukan' ending in '/2'
        $dokumen = DokumenESP::where('institusi_id', $institusiId)
            // ->where('no_rujukan', 'like', '%/2')
            ->orderByDesc('id')
            ->get();

        return view('spbb.penyelaras.maklumat_lejar', compact('institusiId','dokumen'));
    }

    //PENYALURAN - LEJAR - PERMOHONAN
    public function exportPermohonanLayak()
    {
        return Excel::download(new PermohonanLayak, 'senarai_permohonan__layak.xlsx');
    }

    public function uploadedFilePembayaranPermohonan(Request $request)
    {
        $request->validate([
            'modified_excel_file1' => 'required|file|mimes:xlsx,xls|mimetypes:application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);

        $file = $request->file('modified_excel_file1');

        // Use the Laravel Excel package to import data from the Excel file
        $import = new ModifiedPermohonanImport();
        $data = Excel::import($import, $file);

        // Process the imported data and update the permohonan records
        $this->updatePermohonanRecords($import->getModifiedData());
        
        // You may add a success message or redirect to a success page
        return redirect()->back()->with('success', 'Maklumat Lejar telah berjaya dikemaskini.');
    }

    private function updatePermohonanRecords($modifiedData)
    {
        foreach ($modifiedData as $modifiedRecord)
        {
            $noRujukan = $modifiedRecord['no_rujukan_permohonan'];
            $yuranDibayar = $modifiedRecord['yuran_dibayar'];
            $wangSakuDibayar = $modifiedRecord['wang_saku_dibayar'];
            $noBaucer = $modifiedRecord['no_baucer'];
            $perihal = $modifiedRecord['perihal'];
            $tarikhBaucer = $modifiedRecord['tarikh_baucer'];
            $statusPemohon = $modifiedRecord['status_pemohon'];

            // Retrieve the corresponding database record based on no_rujukan_permohonan
            $permohonan = Permohonan::where('no_rujukan_permohonan', $noRujukan)->first();

            //fetch max yuran dan wang saku
            $amaun_yuran = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Yuran')->first();
            $amaun_wang_saku = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Wang Saku')->first();
            
            if ($permohonan) {
                // Update the retrieved database record with the modified data
                $permohonan->update([
                    'yuran_dibayar' => $yuranDibayar,
                    'wang_saku_dibayar' => $wangSakuDibayar,
                    'no_baucer' => $noBaucer,
                    'perihal' => $perihal,
                    'tarikh_baucer' => $tarikhBaucer,
                    'baki_dibayar' => $amaun_yuran->jumlah - $yuranDibayar - $wangSakuDibayar,
                    'status_pemohon' => $statusPemohon
                ]);
                // Optionally, you can log a success message
                Log::info("Record with no_rujukan_permohonan $noRujukan updated successfully.");
            } 
            else {
                // Optionally, log a message or handle the case where no matching record is found
                Log::warning("No record found for no_rujukan_permohonan $noRujukan.");
            }
        }
    }

    //PENYALURAN - LEJAR - TUNTUTAN
    public function exportTuntutanLayak()
    {
        
        return Excel::download(new TuntutanLayak, 'senarai_tuntutan__layak.xlsx');
    }

    public function uploadedFilePembayaranTuntutan(Request $request)
    {
        $request->validate([
            'modified_excel_file2' => 'required|file|mimes:xlsx,xls|mimetypes:application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);

        $file = $request->file('modified_excel_file2');

        // Use the Laravel Excel package to import data from the Excel file
        $import = new ModifiedTuntutanImport();
        $data = Excel::import($import, $file);

        // Process the imported data and update the tuntutan records
        $this->updateTuntutanRecords($import->getModifiedData());
        
        // You may add a success message or redirect to a success page
        return redirect()->back()->with('success', 'Fail telah berjaya dihantar.');
    }

    private function updateTuntutanRecords($modifiedData)
    {
        foreach ($modifiedData as $modifiedRecord)
        {
            $noRujukan = $modifiedRecord['no_rujukan_tuntutan'];
            $yuranDibayar = $modifiedRecord['yuran_dibayar'];
            $wangSakuDibayar = $modifiedRecord['wang_saku_dibayar'];
            $noBaucer = $modifiedRecord['no_baucer'];
            $perihal = $modifiedRecord['perihal'];
            $tarikhBaucer = $modifiedRecord['tarikh_baucer'];
            $statusPemohon = $modifiedRecord['status_pemohon'];

            // Retrieve the corresponding database record based on no_rujukan_tuntutan
            $tuntutan = Tuntutan::where('no_rujukan_tuntutan', $noRujukan)->first();

            //fetch max yuran dan wang saku
            $amaun_yuran = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Yuran')->first();
            $amaun_wang_saku = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Wang Saku')->first();
            
            if ($tuntutan) {
                // Update the retrieved database record with the modified data
                $tuntutan->update([
                    'yuran_dibayar' => $yuranDibayar,
                    'wang_saku_dibayar' => $wangSakuDibayar,
                    'no_baucer' => $noBaucer,
                    'perihal' => $perihal,
                    'tarikh_baucer' => $tarikhBaucer,
                    'baki_dibayar' => $amaun_yuran->jumlah - $yuranDibayar - $wangSakuDibayar,
                    'status_pemohon' => $statusPemohon
                ]);
                // Optionally, you can log a success message
                Log::info("Record with no_rujukan_tuntutan $noRujukan updated successfully.");
            } 
            else {
                // Optionally, log a message or handle the case where no matching record is found
                Log::warning("No record found for no_rujukan_tuntutan $noRujukan.");
            }
        }
    }


    //KEMASKINI BANK
    public function maklumatBank()
    {   
        $user = auth()->user();
        $id = $user->id_institusi;
        $bank = MaklumatBank::where('institusi_id', $id)->first();
        $senarai_bank = SenaraiBank::all();

        // Check if a record exists, and if not, create a new one
        if (!$bank) {
            $bank = new MaklumatBank();
            $bank->institusi_id = $id;
            $bank->nama_akaun = ''; 
            $bank->no_akaun = '';  
        }

        return view('kemaskini.penyelaras.maklumat_bank', compact('user','bank','senarai_bank'));
    }

    public function kemaskiniMaklumatBank(Request $request, $id)
    {
        // Check the id of institusi for the respective user
        $user = auth()->user();

        // Check if a record with the specified institusi_id exists
        $bankExist = MaklumatBank::where('institusi_id', $id)->first();

        $rules = [
            'penyata' => $bankExist
                ? 'file|mimes:pdf,png|max:2048'
                : 'required|file|mimes:pdf,png|max:2048',
        ];

        $messages = [
            'penyata.required' => 'Sila pilih penyata bank.',
            'penyata.file' => 'Fail yang boleh dimuat naik mestilah format PDF atau PNG.',
            'penyata.mimes' => 'Fail yang boleh dimuat naik mestilah format PDF atau PNG.',
            'penyata.max' => 'Saiz fail tidak boleh melebihi 2 MB / 2048 KB.',
        ];

        // Validate the request
        $this->validate($request, $rules, $messages);

        // Handle file upload only if a new file is provided
        if ($request->hasFile('penyata')) {
            $file = $request->file('penyata');
            $extension = strtolower($file->getClientOriginalExtension());
            $fileName = Str::uuid()->toString() . '.' . $extension;

            // Move the uploaded file to the desired directory
            $file->move('assets/dokumen/penyata_bank_islam', $fileName);

            // If the record exists, update it; otherwise, create a new one
            if ($bankExist) {
                $bankExist->update([
                    'bank_id' => $request->input('kod_bank'),
                    'nama_akaun' => $request->input('nama_bank'),
                    'no_akaun' => $request->input('no_acc'),
                    'penyata_bank' => $fileName,
                ]);
            } else {
                // If the record doesn't exist, create a new one with the file
                MaklumatBank::create([
                    'institusi_id' => $id,
                    'bank_id' => $request->input('kod_bank'),
                    'nama_akaun' => $request->input('nama_bank'),
                    'no_akaun' => $request->input('no_acc'),
                    'penyata_bank' => $fileName,
                ]);
            }
        } else {
            // No new file uploaded, update other fields if necessary
            if ($bankExist) {
                $bankExist->update([
                    'bank_id' => $request->input('kod_bank'),
                    'nama_akaun' => $request->input('nama_bank'),
                    'no_akaun' => $request->input('no_acc'),
                ]);
            }
        }

        // Fetch the updated $bank data from the database
        $bank = MaklumatBank::where('institusi_id', $id)->first();

        // Pass senarai bank
        $senarai_bank = SenaraiBank::all();

        session()->flash('success', 'Maklumat bank telah berjaya dikemaskini.');
        return view('kemaskini.penyelaras.maklumat_bank', compact('bank', 'user','senarai_bank'));
    }

    //PENYALURAN - PEMBAYARAN
    public function senaraiPemohonLayak(Request $request)
    {
        // $sesiBayaran = '';
        // $currentMonth = Carbon::now()->month;
        // $currentYear = Carbon::now()->year;

        // if ($currentMonth == 6) {
        //     $sesiBayaran = '1/' . $currentYear;
        // } elseif ($currentMonth == 8) {
        //     $sesiBayaran = '2/' . $currentYear;
        // } elseif ($currentMonth == 10) {
        //     $sesiBayaran = '3/' . $currentYear;
        // } else{
        //     $sesiBayaran = '4/' . $currentYear;
        // }

        $sesiLatest = DB::table('bk_sesi_salur')->orderBy('created_at', 'desc')->first();
        $sesiBayaran =$sesiLatest->sesi;
        
        $user = auth()->user();
        $institusiId = $user->id_institusi;

        // Retrieve data from bk_tarikh_iklan table
        $bk_tarikh_iklan = DB::table('bk_tarikh_iklan')->orderBy('created_at', 'desc')->first();

        $tarikhMula = \Carbon\Carbon::parse($bk_tarikh_iklan->tarikh_mula . ' ' . $bk_tarikh_iklan->masa_mula);
        $tarikhTamat = \Carbon\Carbon::parse($bk_tarikh_iklan->tarikh_tamat . ' ' . $bk_tarikh_iklan->masa_tamat);


        // $permohonanLayak = Permohonan::orderBy('id', 'desc')->where('permohonan.status', '=', '6')->where('permohonan.data_migrate', 'NULL')->get();
        $permohonanLayak = Permohonan::orderBy('id', 'desc')
                            ->where('status', '=', '6')
                            ->whereBetween('tarikh_hantar', [$tarikhMula, $tarikhTamat])
                            ->whereNull('data_migrate')
                            ->get();
        
        $tuntutanLayak = Tuntutan::orderBy('id', 'desc')
                            ->where('status', '=', '6')
                            ->whereBetween('tarikh_hantar', [$tarikhMula, $tarikhTamat])
                            ->whereNull('data_migrate')
                            ->get();


        // $tuntutanLayak = Tuntutan::orderBy('id', 'desc')->where('tuntutan.status', '=', '6')->where('tuntutan.data_migrate', 'NULL')->get();

        $permohonanBerhenti = Permohonan::orderBy('id', 'desc')->where('permohonan.sesi_bayaran', $sesiBayaran)
                                        ->where('permohonan.status', '=', '10');
        $tuntutanBerhenti = Tuntutan::orderBy('id', 'desc')->where('tuntutan.sesi_bayaran', $sesiBayaran)
                                        ->where('tuntutan.status', '=', '10');
        $permohonanDibayar = Permohonan::where('permohonan.sesi_bayaran', $sesiBayaran)
                                        ->where('permohonan.status', '=', '8')
                                        ->where(function($query) {
                                            $query->whereColumn('permohonan.yuran_dibayar', '!=', 'permohonan.yuran_disokong')
                                                ->orWhereColumn('permohonan.wang_saku_dibayar', '!=', 'permohonan.wang_saku_disokong');
                                        });
        $tuntutanDibayar = Tuntutan::where('tuntutan.sesi_bayaran', $sesiBayaran)
                                    ->where('tuntutan.status', '=', '8')
                                    ->where(function($query) {
                                        $query->whereColumn('tuntutan.yuran_dibayar', '!=', 'tuntutan.yuran_disokong')
                                            ->orWhereColumn('tuntutan.wang_saku_dibayar', '!=', 'tuntutan.wang_saku_disokong');
                                    });

        $kutipanBalik = $permohonanBerhenti->union($tuntutanBerhenti)->union($permohonanDibayar)->union($tuntutanDibayar)->get();

        return view('penyaluran.penyelaras.senarai_pembayaran', compact('permohonanLayak','tuntutanLayak','institusiId','kutipanBalik'));
    }

    // MODAL PENYALURAN - PERMOHONAN
    public function hantarInfoBaucerPermohonan(Request $request, $id)
    {
        //fetch max yuran dan wang saku
        $amaun_yuran = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Yuran')->first();
        $amaun_wang_saku = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Wang Saku')->first();

        // Use $smoku_id to associate the data with a specific smoku_id
        $smoku_id = Permohonan::where('id', $id)->value('smoku_id');
        
        // Retrieve and process the form data from $request
        $existingRecord = Permohonan::where('id', $id)->first();

        if ($existingRecord) {
            // Update the respective row in permohonan table
            $existingRecord->yuran_dibayar = number_format($request->yuranDibayar, 2, '.', '');
            $existingRecord->wang_saku_dibayar = number_format($request->wangSakuDibayar, 2, '.', '');
            $existingRecord->baki_dibayar = $amaun_yuran->jumlah - $request->yuranDibayar - $request->wangSakuDibayar;
            $existingRecord->no_baucer = $request->noBaucer;
            $existingRecord->perihal = $request->perihal;
            $existingRecord->tarikh_baucer = $request->tarikhBaucer;
            $existingRecord->save();

            // Update permohonan table
            Permohonan::where('id', $id)->update([
                'status' => 8,
            ]);

            // Update sejarah_permohonan table
            $sejarah = new SejarahPermohonan([
                'smoku_id' => $smoku_id,
                'permohonan_id' => $id,
                'status' => 8,
            ]);
            $sejarah->save();
        }

        //filter for keputusan
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $dibayar = Permohonan::orderBy('id', 'desc')
        ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
            return $q->whereBetween('tarikh_hantar', [$startDate, $endDate]);
        })
        ->where('permohonan.status', '=', '8')->get();

        return redirect()->route('penyelaras.senarai.dibayar', compact('dibayar'));
    }

    //MODAL PENYALURAN - TUNTUTAN
    public function hantarInfoBaucerTuntutan(Request $request, $id)
    {
        //fetch max yuran dan wang saku
        $amaun_yuran = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Yuran')->first();
        $amaun_wang_saku = JumlahTuntutan::where('program', 'BKOKU')->where('jenis', 'Wang Saku')->first();

        // Use $smoku_id to associate the data with a specific smoku_id
        $smoku_id = Tuntutan::where('id', $id)->value('smoku_id');
        
        // Retrieve and process the form data from $request
        $existingRecord = Tuntutan::where('id', $id)->first();

        if ($existingRecord) {
            // Update the respective row in tuntutan_kelulusan table
            $existingRecord->yuran_dibayar = number_format($request->yuranDibayar, 2, '.', '');
            $existingRecord->wang_saku_dibayar = number_format($request->wangSakuDibayar, 2, '.', '');
            $existingRecord->baki_dibayar = $amaun_yuran->jumlah - $request->yuranDibayar - $request->wangSakuDibayar;
            $existingRecord->no_baucer = $request->noBaucer;
            $existingRecord->perihal = $request->perihal;
            $existingRecord->tarikh_baucer = $request->tarikhBaucer;
            $existingRecord->save();

            // Update tuntutan table
            Tuntutan::where('id', $id)->update([
                'status' => 8,
            ]);

            // Update sejarah_tuntutan table
            $sejarah = new Sejarahtuntutan([
                'smoku_id' => $smoku_id,
                'tuntutan_id' => $id,
                'status' => 8,
            ]);
            $sejarah->save();
        }

        //filter for keputusan
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $dibayar = Tuntutan::orderBy('id', 'desc')
        ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
            return $q->whereBetween('tarikh_hantar', [$startDate, $endDate]);
        })
        ->where('tuntutan.status', '=', '8')->get();

        return redirect()->route('penyelaras.senarai.dibayar', compact('dibayar'));
    }

    //PENYALURAN - DIBAYAR
    public function senaraiPemohonDibayar(Request $request)
    {
        set_time_limit(1200);
        $permohonanDibayar = Permohonan::orderBy('id', 'desc')->where('permohonan.status', '=', '8')->get();
        $tuntutanDibayar = Tuntutan::orderBy('id', 'desc')->where('tuntutan.status', '=', '8')->get();

        return view('penyaluran.penyelaras.senarai_permohonan_dibayar', compact('permohonanDibayar','tuntutanDibayar'));
    }

    // Modal view maklumat baucer
    public function updateMaklumatBaucerPermohonan(Request $request, $permohonanId)
    {
        $permohonan = Permohonan::find($permohonanId);

        $permohonan->yuran_dibayar = $request->input('yuranDibayar');
        $permohonan->wang_saku_dibayar = $request->input('wangSakuDibayar');
        $permohonan->no_baucer = $request->input('noBaucer');
        $permohonan->perihal = $request->input('perihal');
        $permohonan->tarikh_baucer = $request->input('tarikhBaucer');

        $permohonan->save();

        session()->flash('success', 'Maklumat baucer telah berjaya dikemaskini.');

        return redirect('/penyelaras/penyaluran/permohonan-tuntutan/dibayar');
    }

    public function updateMaklumatBaucerTuntutan(Request $request, $tuntutanId)
    {
        $tuntutan = Tuntutan::find($tuntutanId);

        $tuntutan->yuran_dibayar = $request->input('yuranDibayar');
        $tuntutan->wang_saku_dibayar = $request->input('wangSakuDibayar');
        $tuntutan->no_baucer = $request->input('noBaucer');
        $tuntutan->perihal = $request->input('perihal');
        $tuntutan->tarikh_baucer = $request->input('tarikhBaucer');

        $tuntutan->save();

        session()->flash('success', 'Maklumat baucer telah berjaya dikemaskini.');

        return redirect('/penyelaras/penyaluran/permohonan-tuntutan/dibayar');
    }

    public function deleteItemTuntutan($id)
    {
        // $tuntutan = Tuntutan::orderBy('id', 'desc')->where('id',$id)->first();
        $tuntutan_item = TuntutanItem::where('id', $id)->first();

        if ($tuntutan_item) 
        {
            DB::table('tuntutan_item')->where('id',$tuntutan_item->id)->delete();
        } 
        
        return back();
    }

    public function deleteTuntutan($id)
    {
        $smoku_id = Smoku::where('id', $id)->first();
        $permohonan_id = Permohonan::orderBy('id', 'desc')->where('smoku_id',$id)->first();
        $tuntutan = Tuntutan::orderBy('id', 'desc')->where('smoku_id',$id)->where('permohonan_id',$permohonan_id->id)->first();

        if ($tuntutan) {

            DB::table('tuntutan')->where('id',$tuntutan->id)->delete(); //delete permohonan
            DB::table('tuntutan_item')->where('tuntutan_id',$tuntutan->id)->delete();
            DB::table('sejarah_tuntutan')->where('tuntutan_id',$tuntutan->id)->delete();
        } 
        
        return redirect()->route('bkoku.sejarah.tuntutan');
    }

    public function batalTuntutan($id)
    {
        $permohonan_id = Permohonan::orderBy('id', 'desc')->where('smoku_id',$id)->first();
        $tuntutan_id = Tuntutan::orderBy('id', 'desc')->where('smoku_id',$id)->where('permohonan_id',$permohonan_id->id)->first();

        DB::table('tuntutan')->orderBy('id', 'asc')->where('smoku_id',$id)->where('permohonan_id',$permohonan_id->id)->where('id',$tuntutan_id->id)
            ->update([
                'status' => 9
            ]);

        SejarahTuntutan::create([
            'smoku_id' => $id,
            'tuntutan_id' => $tuntutan_id->id,
            'status' => 9
        ]);
           
        return redirect()->route('bkoku.sejarah.tuntutan')->with('permohonan', 'Tuntutan telah dibatalkan.');      
    }

    public function senaraiPelajarInstitusi()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($infoipt && $infoipt->id_induk != null && $infoipt->id_induk == $infoipt->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        } else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection
        }

        $idInstitusiList = $infoiptCollection->pluck('id_institusi');

        $institusiPengajian = InfoIpt::whereIn('id_institusi', $idInstitusiList)->orderBy('nama_institusi')->get();

        return view('kemaskini.penyelaras.senarai_pelajar_institusi', compact('institusiPengajian'));
    }

    public function getSenaraiPelajarPenyelaras()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();
        $statusPermohonan = DB::table('bk_status')->pluck('status', 'kod_status');

        if ($infoipt && $infoipt->id_induk != null && $infoipt->id_induk == $infoipt->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        } else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection
        }

        $idInstitusiList = $infoiptCollection->pluck('id_institusi');

        $pelajar = Smoku::whereHas('akademik', function ($query) use ($idInstitusiList) {
                $query->where('status', 1)
                    ->whereIn('id_institusi', $idInstitusiList);
            })
            ->whereHas('permohonan', function ($query) {
                $query->whereIn('program', ['BKOKU', 'PPK']);
            })
            ->with(['akademik' => function ($query) use ($idInstitusiList) {
                $query->where('status', 1)
                    ->whereIn('id_institusi', $idInstitusiList)
                    ->with('infoipt');
                },
                'permohonan' => function ($query) {
                    $query->whereIn('program', ['BKOKU', 'PPK'])->orderByDesc('id');
                }
            ])
            ->orderBy('nama')
            ->get()
            ->map(function ($item) use ($statusPermohonan) {
                $akademik = $item->akademik->first();
                $permohonan = $item->permohonan->first();

                return [
                    'id' => $item->id,
                    'smoku_id' => $item->id,
                    'nama' => $item->nama,
                    'no_kp' => $item->no_kp,
                    'no_daftar_oku' => $item->no_daftar_oku,
                    'program' => $permohonan->program ?? '-',
                    'nama_kursus' => $akademik->nama_kursus ?? '-',
                    'nama_institusi' => $akademik->infoipt->nama_institusi ?? '-',
                    'tarikh_mula' => $akademik->tarikh_mula ?? '',
                    'tarikh_tamat' => $akademik->tarikh_tamat ?? '',
                    'status_aktif' => $akademik->tarikh_tamat && Carbon::parse($akademik->tarikh_tamat)->gte(now()),
                    'kod_status_permohonan' => $permohonan->status ?? null,
                    'status_permohonan' => $permohonan
                        ? Str::title(Str::lower($statusPermohonan[$permohonan->status] ?? '-'))
                        : '-',
                ];
            });
    


        return response()->json($pelajar);
    }


    public function profilPelajarInstitusi($smoku_id)
    {   
        $smoku = Smoku::leftJoin('bk_jenis_oku','bk_jenis_oku.kod_oku','=','smoku.kategori')
            ->leftJoin('bk_jantina','bk_jantina.kod_jantina','=','smoku.jantina')
            ->leftJoin('bk_keturunan', 'bk_keturunan.kod_keturunan', '=', 'smoku.keturunan')
            ->where('smoku.id', $smoku_id)
            ->get(['smoku.*','smoku.id as smoku_id','bk_jenis_oku.*','bk_jantina.*','bk_keturunan.*'])
            ->first();
        $butiranPelajar = ButiranPelajar::where('smoku_id', $smoku->smoku_id)->first();
        
        $negeri = Negeri::all()->sortBy('id');
        $bandar = Bandar::all()->sortBy('id');
        $keturunan = Keturunan::all()->sortBy('id');
        $agama = Agama::all()->sortBy('id');
        $parlimen = Parlimen::all()->sortBy('id');
        $dun = Dun::all()->sortBy('id');
        $oku = JenisOku::all()->sortBy('id');

        $waris = Waris::where('smoku_id', $smoku->smoku_id)->first();
        $hubungan = Hubungan::all()->sortBy('kod_hubungan');

        $akademik = Akademik::where('smoku_id', $smoku->smoku_id)->where('status', 1)->first();
        

        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection for consistency
        }
        
        // Extract all `id_institusi` values (handles both single and multiple records)
        $idInstitusiList = $infoiptCollection->pluck('id_institusi');
        $institusi = InfoIpt::whereIn("id_institusi",$idInstitusiList)->orderby("nama_institusi","asc")->select('id_institusi','nama_institusi')->get();
        // dd($institusi);

        $peringkat = PeringkatPengajian::all()->sortBy('kod_peringkat');
        $kursus = Kursus::all()->sortBy('nama_kursus');
        $mod = Mod::all()->sortBy('kod_mod');
        $biaya = SumberBiaya::all()->sortBy('id');
        $penaja = Penaja::orderby("penaja","asc")->get();
        $penajaArray = $penaja->toArray();

        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', $smoku->smoku_id)->first();
        $dokumen = Dokumen::where('permohonan_id', $permohonan->id)->get();
        $senaraiDokumen = BkDokumen::where('status', 1)->orderBy('susunan')->orderBy('kod_dokumen')->get();
        $bolehKemaskiniProfil = !$this->profilDikunciSemasaTajaan($akademik, $permohonan);

        return view('kemaskini.penyelaras.profil_pelajar_institusi',compact('smoku','butiranPelajar','negeri','keturunan','agama','bandar','parlimen','dun','oku','waris','hubungan','akademik','institusi','peringkat','kursus','mod','biaya','penaja','penajaArray','dokumen','permohonan','bolehKemaskiniProfil','senaraiDokumen'));
    }

    public function peringkatProfilPelajar($ipt=0)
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

    public function kursusProfilPelajar($kodperingkat=0,$ipt=0)
    {

        $kursusData['data'] = Kursus::orderby("nama_kursus","asc")
            // ->select('id_institusi','kod_peringkat','nama_kursus')
            ->where('kod_peringkat',$kodperingkat)
            ->where('id_institusi',$ipt)
            ->get();

        return response()->json($kursusData);

    }

    public function simpanProfilPelajarInstitusi(Request $request, $smoku_id)
    {  
    
        $smoku = Smoku::where('id', $smoku_id)->first();
        $butiran_pelajar = ButiranPelajar::where('smoku_id',$smoku->id)->first();
        $waris = Waris::where('smoku_id',$smoku->id)->first();
        $akademik = Akademik::where('smoku_id',$smoku->id)->where('status', 1)->first();

        $permohonan = Permohonan::orderBy('id', 'desc')->where('smoku_id', $smoku->id)->first();

        if ($this->profilDikunciSemasaTajaan($akademik, $permohonan)) {
            return back()->with('failed', 'Maklumat peribadi dan peringkat pengajian hanya boleh dikemaskini ketika tempoh pembukaan sistem.');
        }

        $senaraiDokumen = BkDokumen::where('status', 1)->get();
        $docRules = $this->dokumenUploadRules();
        $request->validate(
            $senaraiDokumen
                ->mapWithKeys(fn ($dokumen) => ["upload_{$dokumen->input_name}" => $docRules])
                ->toArray(),
            ['*.max' => 'Saiz fail :attribute tidak boleh melebihi 2 MB.'],
            $senaraiDokumen
                ->mapWithKeys(fn ($dokumen) => ["upload_{$dokumen->input_name}" => $dokumen->nama_dokumen])
                ->toArray()
        );

        $dokumen1 = Dokumen::where('permohonan_id', $permohonan->id)->where('id_dokumen', 1)->first();
        $dokumen2 = Dokumen::where('permohonan_id', $permohonan->id)->where('id_dokumen', 2)->first();

        // Get the current values
        $currentValues = [
            'nama' => $smoku->nama,
            'no_kp' => $smoku->no_kp,
            'jantina' => $smoku->jantina,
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
            'no_daftar_oku' => $smoku->no_daftar_oku,
            'kategori' => $smoku->kategori,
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
            'upload_akaunBank' => $dokumen1->dokumen ?? '',
            'nota_akaunBank' => $dokumen1->catatan ?? '',
            'upload_suratTawaran' => $dokumen2->dokumen ?? '',
            'nota_suratTawaran' => $dokumen2->catatan ?? ''
        ];
        

        // Update the values
        $smoku->update([
            'nama' => strtoupper($request->nama_pelajar),
            'email' => $request->emel,
            'jantina' => $request->jantina,
            'keturunan' => $request->keturunan,
            'no_daftar_oku' => $request->no_daftar_oku,
            'kategori' => $request->oku,
        ]);

        //Semak table user dah ada ic betul ke tak. kalau ada delete dulu
        if ($request->no_kp != $smoku->no_kp) {
            // Check if the new no_kp already exists in the users table
            $user_ada = User::where('no_kp', $request->no_kp)->get();

            if ($user_ada->isNotEmpty()) {
                // Delete all users with the new no_kp to prevent conflict
                User::where('no_kp', $request->no_kp)->delete();
            }

            // Now update the user with the old no_kp to the new one
            User::where('no_kp', $smoku->no_kp)
                ->update([
                    'nama' => strtoupper($request->nama_pelajar),
                    'no_kp' => $request->no_kp,
                    'email' => $request->emel ?? ''
                ]);
        } else {
            // no_kp not changed, just update name/email
            User::where('no_kp', $smoku->no_kp)
                ->update([
                    'nama' => strtoupper($request->nama_pelajar),
                    'email' => $request->emel ?? ''
                ]);
        }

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

        if($akademik != null) {
            Akademik::where('smoku_id' ,$smoku->id)->where('status', 1)
                ->update([
                    'id_institusi' => $request->id_institusi,
                    'no_pendaftaran_pelajar' => $request->no_pendaftaran_pelajar,
                    // 'peringkat_pengajian' => $request->peringkat_pengajian,
                    // 'nama_kursus' => $request->nama_kursus,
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
                ]);
        }

        

        $runningNumber = rand(1000, 9999);
        $uploadPath = 'assets/dokumen/permohonan';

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
            'no_daftar_oku' => $request->no_daftar_oku,
            'kategori' => $request->oku,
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
            $permohonans = Permohonan::where('smoku_id', $smoku->id)->get();

            // Update no_kp in smoku first
            if ($request->no_kp != $smoku->no_kp) {
                //semak dalam smoku no_kp
                $smoku_ada = Smoku::where('no_kp', $request->no_kp)->get();
                
                if ($smoku_ada->isNotEmpty()) {
                    // Delete all matching entries
                    Smoku::where('no_kp', $request->no_kp)->delete();

                }
                Smoku::where('id', $smoku->id)
                    ->update(['no_kp' => $request->no_kp]);
            }

            // Update akademik
            if ($request->peringkat_pengajian != $akademik->peringkat_pengajian) {
                if ($permohonans->firstWhere('status', '<', 6)) {
                    Akademik::where('smoku_id', $smoku->id)
                        ->where('status', 1)
                        ->update([
                            'peringkat_pengajian' => $request->peringkat_pengajian,
                            'nama_kursus' => $request->nama_kursus,
                        ]);
                } else {
                    return back()->with('failed', 'Maklumat peringkat pengajian tidak boleh dikemaskini.');
                }
            } else {
                // peringkat unchanged, only update course name
                Akademik::where('smoku_id', $smoku->id)
                    ->where('status', 1)
                    ->update([
                        'nama_kursus' => $request->nama_kursus,
                    ]);
            }

            // Loop through permohonan to update only the matching one
            foreach ($permohonans as $permohonan) {
                $parts = explode('/', $permohonan->no_rujukan_permohonan);

                if (count($parts) === 3) {
                    $updateRujukan = false;

                    // If old peringkat matches akademik before update
                    if ($parts[1] == $akademik->peringkat_pengajian) {

                        // Update peringkat part in rujukan if it changed
                        if ($request->peringkat_pengajian != $akademik->peringkat_pengajian) {
                            $parts[1] = $request->peringkat_pengajian;
                            $updateRujukan = true;
                        }

                    }

                    // Update no_kp part in rujukan if it changed
                    if ($request->no_kp != $smoku->no_kp) {
                        $parts[2] = $request->no_kp;
                        $updateRujukan = true;
                    }

                    if ($updateRujukan) {
                        $new_no_rujukan = implode('/', $parts);
                        $permohonan->update([
                            'no_rujukan_permohonan' => $new_no_rujukan,
                        ]);
                    }
                }
            }

            $tuntutans = Tuntutan::where('smoku_id', $smoku->id)->get();

            foreach ($tuntutans as $tuntutan) {
                $parts = explode('/', $tuntutan->no_rujukan_tuntutan);

                if (count($parts) === 4) { // Ensure it's in format B/peringkat/no_kp/n
                    $updateRujukan = false;

                    // Match only tuntutan with peringkat same as request
                    if ($parts[1] == $request->peringkat_pengajian) {

                        // Update peringkat_pengajian
                        if ($request->peringkat_pengajian != $akademik->peringkat_pengajian) {
                            if ($permohonan && $permohonan->status < 6) {
                                $parts[1] = $request->peringkat_pengajian;
                                $updateRujukan = true;
                            } else {
                                return back()->with('failed', 'Maklumat peringkat pengajian tidak boleh dikemaskini.');
                            }
                        }
                    
                    }

                    // Update no_kp
                    if ($request->no_kp != $smoku->no_kp) {
                        $parts[2] = $request->no_kp;
                        $updateRujukan = true;
                    }

                    // Apply update if needed
                    if ($updateRujukan) {
                        $new_no_rujukan_tuntutan = implode('/', $parts);
                        $tuntutan->update([
                            'no_rujukan_tuntutan' => $new_no_rujukan_tuntutan,
                        ]);
                    }
                }
            }

            //update mod or sumber biaya = layak yuran or wang saku sahaja
            if ($request->sumber_biaya != $akademik->sumber_biaya || $request->mod != $akademik->mod) {
                if ($permohonan) {
                    $mod = $request->mod;
                    // dd($mod);
                    $sumber = $request->sumber_biaya;
                    //  dd($sumber);

                    $yuran = null;
                    $wang_saku = null;

                    $mod1 = 1;
                    $mod2 = 2;
                    $mod34 = [3, 4];
                    $sumber_layak = [3, 4, 5];
                    $sumber_tidak = [1, 2];

                    

                    if ($mod == $mod1 && in_array($sumber, $sumber_layak)) {
                        // dd('sini');
                        $yuran = 1;
                        $wang_saku = 1;
                    } elseif ($mod == $mod1 && in_array($sumber, $sumber_tidak)) {
                        // dd('sini ke');
                        $yuran = null;
                        $wang_saku = 1;
                    } elseif ($mod == $mod2 && in_array($sumber, $sumber_layak)) {
                        // dd('ke sini');
                        $yuran = 1;
                        $wang_saku = null;
                    } elseif ($mod == $mod2 && in_array($sumber, $sumber_tidak)) {
                        // dd('atau sini');
                        $yuran = null;
                        $wang_saku = null;
                    } elseif (in_array($mod, $mod34) && in_array($sumber, $sumber_layak)) {
                        // dd('sini eh');
                        $yuran = 1;
                        $wang_saku = null;
                    }

                    // dd($yuran);
                    // dd($wang_saku);
                    Permohonan::where('smoku_id', $smoku->id)
                        ->update([
                            'yuran' => $yuran,
                            'wang_saku' => $wang_saku,
                        ]);
                }
            }


            return back()->with('success', 'Maklumat profil berjaya dikemaskini.');

            
        }

        // No updates were made
        return back();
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

    public function senaraiPenyelarasInstitusi()
    {
        $user = Auth::user();

        if ((string) $user->tahap === '3') {
            $institusiPengajian = InfoIpt::whereIn('jenis_institusi', ['UA', 'P', 'KK'])
                ->orderBy('nama_institusi')
                ->get();
        } else {
            $infoipt = InfoIpt::where('id_institusi', $user->id_institusi)->first();

            if ($infoipt && $infoipt->id_induk != null && $infoipt->id_induk == $infoipt->id_institusi) {
                $infoiptCollection = InfoIpt::where('id_induk', $user->id_institusi)->get();
            } else {
                $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection
            }

            $idInstitusiList = $infoiptCollection->pluck('id_institusi');
            $institusiPengajian = InfoIpt::whereIn('id_institusi', $idInstitusiList)->orderBy('nama_institusi')->get();
        }

        $tahap = Role::all()->sortBy('id');
        $infoipt = InfoIpt::where('jenis_institusi','!=', 'IPTS')->orderBy('nama_institusi')->get();
        $infoppk = InfoIpt::whereIn('id_institusi', ['01055','00938','01127','00933','00031','00331'])->orderBy('nama_institusi')->get();
        $getSenaraiPenyelarasRoute = (string) $user->tahap === '3' ? 'sekretariat.getSenaraiPenyelaras' : 'penyelaras.getSenaraiPenyelaras';
        $kemaskiniPenyelarasRoute = (string) $user->tahap === '3' ? 'sekretariat.kemaskini.penyelaras' : 'penyelaras.kemaskini.penyelaras';

        return view('kemaskini.penyelaras.senarai_penyelaras_institusi', compact('institusiPengajian', 'tahap', 'infoipt', 'infoppk', 'getSenaraiPenyelarasRoute', 'kemaskiniPenyelarasRoute'));
    }

    public function getSenaraiPenyelaras()
    {
        $user = Auth::user();
        $penyelarasQuery = User::whereIn('users.tahap', [2,6]) // Penyelaras sahaja
            ->with(['role','infoipt'])
            ->orderBy('created_at', 'desc');

        if ((string) $user->tahap === '3') {
            $penyelarasQuery->whereHas('infoipt', function ($query) {
                $query->whereIn('jenis_institusi', ['UA', 'P', 'KK']);
            });
        } else {
            $infoipt = InfoIpt::where('id_institusi', $user->id_institusi)->first();

            if ($infoipt && $infoipt->id_induk != null && $infoipt->id_induk == $infoipt->id_institusi) {
                $infoiptCollection = InfoIpt::where('id_induk', $user->id_institusi)->get();
            } else {
                $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection
            }

            $idInstitusiList = $infoiptCollection->pluck('id_institusi');
            $penyelarasQuery->whereIn('id_institusi', $idInstitusiList);
        }

        $penyelaras = $penyelarasQuery
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nama' => $item->nama,
                    'no_kp' => $item->no_kp,
                    'email' => $item->email,
                    'tahap' => $item->role->id ?? null,
                    'peranan' => $item->role->name ?? '-',
                    'institusi' => $item->infoipt->nama_institusi ?? '-',
                    'id_institusi' => $item->infoipt->id_institusi ?? null,
                    'jawatan' => $item->jawatan,
                    'created_at' => $item->created_at,
                    'status' => $item->status
                ];
            });
    


        return response()->json($penyelaras);
    }

    public function kemaskiniPenyelaras(Request $request)
    {
        $redirectRoute = (string) Auth::user()->tahap === '3' ? 'sekretariat.senarai.penyelaras' : 'senarai.penyelaras';

        $request->validate([
            'nama' => ['required', 'string'],
            'email' => ['required', 'email'],
            'no_kp' => ['required', 'string'],
            'tahap' => ['required'],
            'jawatan' => ['required', 'string'],
            'id_institusi' => ['required_without_all:edit_institusi_ipt,edit_institusi_ppk'],
            'edit_institusi_ipt' => ['required_without_all:id_institusi,edit_institusi_ppk'],
            'edit_institusi_ppk' => ['required_without_all:id_institusi,edit_institusi_ipt'],
        ]);

        $user = User::where('no_kp', $request->no_kp)->first();
        $status = $request->input('status');
        if ($status === null) {
            $status = $user ? $user->status : 1;
        }

        // Generate a random password
        $characters = 'abcdef12345!@#$%^&';
        $password_length = 12;
        $password = '';
        for ($i = 0; $i < $password_length; $i++) {
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        // Determine institution ID
        $institutionId = $request->edit_institusi_ipt ?? $request->edit_institusi_ppk ?? $request->id_institusi;

        // dd($institutionId);
        if (is_null($user)) {
            // Create new user
            $user = User::create([
                'nama' => strtoupper($request->nama),
                'no_kp' => $request->no_kp,
                'email' => $request->email,
                'tahap' => $request->tahap,
                'jawatan' => strtoupper($request->jawatan),
                'password' => Hash::make($password),
                'status' => $status,
                'id_institusi' => $institutionId,
            ]);

            Mail::to($request->email)->send(new MailDaftarPentadbir($request->email, $request->no_kp, $password));

            // return response()->json(['message' => 'Emel notifikasi telah dihantar kepada ' . $request->nama]);
        }

        // User exists – check if status changed
        if ($user->status != $status) {
            $user->update([
                'nama' => strtoupper($request->nama),
                'email' => $request->email,
                'tahap' => $request->tahap,
                'jawatan' => strtoupper($request->jawatan),
                'status' => $status,
                'id_institusi' => $institutionId,
            ]);

            if ($status == 1) {
                return redirect()->route($redirectRoute)->with('message', 'Status pengguna ' . $request->nama . ' telah diaktifkan.');
            } else {
                return redirect()->route($redirectRoute)->with('tidak', 'Status pengguna ' . $request->nama . ' telah ditukar tidak aktif.');
            }
        }

        // Status remains the same – just update info
        $user->update([
            'nama' => strtoupper($request->nama),
            'email' => $request->email,
            'tahap' => $request->tahap,
            'jawatan' => strtoupper($request->jawatan),
            'id_institusi' => $institutionId,
        ]);

        return redirect()->route($redirectRoute);
    }

    public function senaraiPelajar()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        // else if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk != $infoipt ->id_institusi) {
        //     $infoiptCollection = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->get();
        // } 
        else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection for consistency
        }
        
        // Extract all `id_institusi` values (handles both single and multiple records)
        $idInstitusiList = $infoiptCollection->pluck('id_institusi');

        $akademikSemasa = DB::table('smoku_akademik')
            ->selectRaw('smoku_id, MAX(id) as akademik_id')
            ->where('status', 1)
            ->groupBy('smoku_id');
        $pertukaranTerkini = DB::table('tukar_institusi')
            ->selectRaw('smoku_id, MAX(id) as pertukaran_id')
            ->groupBy('smoku_id');
        $pendaftaranPelajar = DB::table('users')
            ->selectRaw('no_kp, MIN(created_at) as tarikh_daftar')
            ->groupBy('no_kp');
        $institusiTerkini = DB::table('bk_info_institusi')
            ->selectRaw('id_institusi, MAX(id) as institusi_id')
            ->groupBy('id_institusi');

        $pelajar = Smoku::joinSub($akademikSemasa, 'akademik_semasa', function ($join) {
            $join->on('akademik_semasa.smoku_id', '=', 'smoku.id');
        })
        ->join('smoku_akademik', 'smoku_akademik.id', '=', 'akademik_semasa.akademik_id')
        ->joinSub($institusiTerkini, 'institusi_terkini', function ($join) {
            $join->on('institusi_terkini.id_institusi', '=', 'smoku_akademik.id_institusi');
        })
        ->join('bk_info_institusi', 'bk_info_institusi.id', '=', 'institusi_terkini.institusi_id')
        ->joinSub($pendaftaranPelajar, 'pendaftaran_pelajar', function ($join) {
            $join->on('pendaftaran_pelajar.no_kp', '=', 'smoku.no_kp');
        })
        ->leftJoinSub($pertukaranTerkini, 'pertukaran_terkini', function ($join) {
            $join->on('pertukaran_terkini.smoku_id', '=', 'smoku.id');
        })
        ->leftJoin('tukar_institusi', 'tukar_institusi.id', '=', 'pertukaran_terkini.pertukaran_id')
        ->where(function ($query) use ($idInstitusiList) {
            $query->whereIn('smoku_akademik.id_institusi', $idInstitusiList)
                  ->orWhere(function ($subQuery) use ($idInstitusiList) {
                      $subQuery->whereIn('tukar_institusi.id_institusi_baru', $idInstitusiList)
                               ->where('tukar_institusi.status', '=', 1);
                  });
        })
        ->orderBy('smoku.id', 'DESC')
        ->get(['smoku.*','smoku.id as smoku_id','smoku_akademik.*', 'bk_info_institusi.id_institusi', 'bk_info_institusi.nama_institusi', 'bk_info_institusi.jenis_institusi','pendaftaran_pelajar.tarikh_daftar', 'tukar_institusi.id as pertukaran_id', 'tukar_institusi.status as status_pertukaran', 'tukar_institusi.id_institusi_baru as institusi_baru_pertukaran']);

        $infoipt = InfoIpt::where('jenis_institusi', 'UA')->orderBy('nama_institusi')->get(['id_institusi', 'nama_institusi']);
        $infoiptIPTS = InfoIpt::where('jenis_institusi', 'IPTS')->orderBy('nama_institusi')->get(['id_institusi', 'nama_institusi']);
        $infoiptP = InfoIpt::where('jenis_institusi', 'P')->orderBy('nama_institusi')->get(['id_institusi', 'nama_institusi']);
        $infoiptKK = InfoIpt::where('jenis_institusi', 'KK')->orderBy('nama_institusi')->get(['id_institusi', 'nama_institusi']);

        $statusPermohonan = DB::table('bk_status')->pluck('status', 'kod_status');
        $permohonanTerkini = Permohonan::whereIn('smoku_id', $pelajar->pluck('smoku_id'))
            ->whereIn('program', ['BKOKU', 'PPK'])
            ->orderByDesc('id')
            ->get(['smoku_id', 'status', 'program'])
            ->groupBy('smoku_id')
            ->map(function ($permohonan) {
                return $permohonan->first();
            });

        foreach ($pelajar as $item) {
            $permohonan = $permohonanTerkini->get($item->smoku_id);
            $item->program_permohonan = $permohonan->program ?? '-';
            $item->kod_status_permohonan = $permohonan->status ?? null;
            $item->status_permohonan = $permohonan
                ? Str::title(Str::lower($statusPermohonan[$permohonan->status] ?? '-'))
                : '-';
            $item->status_aktif = $item->tarikh_tamat && Carbon::parse($item->tarikh_tamat)->gte(now());
        }

        $institusiPengajian = InfoIpt::whereIn('id_institusi', $idInstitusiList)
            ->orderBy('nama_institusi')
            ->get();

        return view('kemaskini.penyelaras.senarai_pelajar', compact('pelajar','infoipt','infoiptIPTS','infoiptP','infoiptKK','institusiPengajian'));
    }

    public function tukarInstitusi(Request $request, $id)
    {
        $tukar_institusi = TukarInstitusi::updateOrCreate(['smoku_id' => $id]);

        $tukar_institusi->smoku_id = $id;
        $tukar_institusi->id_institusi = $request->input('id_institusi_asal');
        $tukar_institusi->id_institusi_baru = $request->input('id_institusi');
        $tukar_institusi->status = 0;

        $tukar_institusi->save();

        // Redirect to the original page
        return redirect()->back()->with('success', 'Permohonan tukar institusi berjaya dihantar untuk semakan Sekretariat BKOKU KPT.');
    }

    public function terimaPelajar(Request $request, $id)
    {
        Akademik::updateOrCreate(['smoku_id' => $id, 'status' => 1],
        [
            'id_institusi' => $request->id_baru,
            'nama_kursus' => NULL,
            'mod' => NULL,
            'tempoh_pengajian' => NULL,
            'bil_bulan_per_sem' => NULL,
            'sesi' => NULL,
            'no_pendaftaran_pelajar' => NULL,
            'tarikh_mula' => NULL,
            'tarikh_tamat' => NULL,
            'sem_semasa' => NULL,
            'sumber_biaya' => NULL,
            'sumber_lain' => NULL,
            'nama_penaja' => NULL,
            'penaja_lain' => NULL,
        ]);

        DB::table('smoku_penyelaras')
        ->updateOrInsert(
            ['smoku_id' => $id],
            [
                'penyelaras_id' => Auth::user()->id,
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $permohonan = Permohonan::where('smoku_id', $id)
            ->orderBy('id', 'desc')
            ->first();

        if ($permohonan) {
            $permohonan->update([
                'perakuan' => NULL,
                'status' => '1',
            ]);
        }

        // Redirect to the original page
        return redirect()->back()->with('success', 'Tukar institusi berjaya.');
    }

    public function senaraiSuratTawaranBKOKU()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();

        if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        // else if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk != $infoipt ->id_institusi) {
        //     $infoiptCollection = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->get();
        // } 
        else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection for consistency
        }
        
        // Extract all `id_institusi` values (handles both single and multiple records)
        $idInstitusiList = $infoiptCollection->pluck('id_institusi');

        $institusiPengajian = InfoIpt::orderBy('nama_institusi')->whereIn('id_institusi', $idInstitusiList)->get();
        
        return view('kemaskini.penyelaras.senarai_surat_tawaran', compact('institusiPengajian'));


    }

    public function getSenaraiLayakBKOKU()
    {
        $infoipt = InfoIpt::where('id_institusi', Auth::user()->id_institusi)->first();
        $statusPermohonan = DB::table('bk_status')->pluck('status', 'kod_status');

        if ($infoipt && $infoipt->id_induk != null && $infoipt ->id_induk == $infoipt ->id_institusi) {
            $infoiptCollection = InfoIpt::where('id_induk', Auth::user()->id_institusi)->get();
        }
        else {
            $infoiptCollection = collect([$infoipt]); // Wrap single object in a collection for consistency
        }
        
        // Extract all `id_institusi` values (handles both single and multiple records)
        $idInstitusiList = $infoiptCollection->pluck('id_institusi');
        
        $pelajar = Smoku::whereHas('akademik', function ($query)  use ($idInstitusiList) {
                $query->where('status', 1)
                      ->whereIn('id_institusi', $idInstitusiList);
            })
            ->whereHas('permohonan', function ($query) {
                $query->whereIn('status', [6, 8]);
            })
            ->with(['akademik' => function ($query) use ($idInstitusiList) {
                $query->where('status', 1)->whereIn('id_institusi', $idInstitusiList)->with(['infoipt', 'peringkat']);
                 },
            'permohonan' => function ($query) {
                $query->whereIn('status', [6, 8])->orderByDesc('id');
            }])
            ->orderBy('nama')
            ->get()
            ->map(function ($item) use ($statusPermohonan) {
                // Ambil hanya satu rekod akademik yang status=1
                $akademik = $item->akademik->first();
                // Ambil hanya satu rekod permohonan latest
                $permohonan = $item->permohonan->first();
                return [
                    'id' => $item->id,
                    'smoku_id' => $item->id,
                    'nama' => $item->nama,
                    'no_kp' => $item->no_kp,
                    'peringkat_pengajian' => ucfirst(strtolower($akademik->peringkat->peringkat)) ?? '-',
                    'nama_kursus' => $akademik->nama_kursus ?? '-',
                    'nama_institusi' => $akademik->infoipt->nama_institusi ?? '-',
                    'tarikh_mula' => $akademik->tarikh_mula ?? '',
                    'tarikh_tamat' => $akademik->tarikh_tamat ?? '',
                    'permohonan_id' => $permohonan->id ?? '',
                    'program' => $permohonan->program ?? '',
                    'kod_status_permohonan' => $permohonan->status ?? null,
                    'status_permohonan' => $permohonan
                        ? Str::title(Str::lower($statusPermohonan[$permohonan->status] ?? '-'))
                        : '-',
                    'status_aktif' => $akademik->tarikh_tamat && Carbon::parse($akademik->tarikh_tamat)->gte(now())
                ];
            });

        return response()->json($pelajar);



    }

}
