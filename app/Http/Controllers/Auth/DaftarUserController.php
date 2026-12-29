<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Hubungan;
use App\Models\JenisOku;
use App\Models\Keturunan;
use Illuminate\Http\Request;
use App\Models\Smoku;
use App\Models\TarikhIklan;
use App\Models\User;
use DateTime;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use JsonException;

class DaftarUserController extends Controller
{
    public function create(Request $request)
    {   
        $iklan = TarikhIklan::orderBy('created_at', 'desc')->first();
        $catatan = $iklan->catatan ?? "";

        return view('pages.auth.register', compact('catatan'));
    }

    private function jkmClient(string $noKp): Client
    {
        if (!app()->environment('local') || config('services.jkm.mock') !== true) {
            return new Client();
        }

        // Keep all local mock requests offline, including unknown ICs.
        $suffix = substr($noKp, -1);
        $response = match ($noKp) {
            '111111111111', '111111111112', '111111111113', '111111111114', '111111111115' => new Response(200, [], json_encode(['data' => [
                'NO_ID' => $noKp,
                'NO_ID_TENTERA' => null,
                'NAMA_PENUH' => 'PELAJAR UJIAN ' . $suffix,
                'NO_DAFTAR_OKU' => 'PH111111111' . $suffix,
                'KATEGORI' => 'FIZIKAL',
                'JANTINA' => 'LELAKI',
                'TARIKH_LAHIR' => '01/01/2003',
                'UMUR' => now()->year - 2003,
                'KETURUNAN' => 'MELAYU',
                'TEL_RUMAH' => null,
                'TEL_BIMBIT' => '0100000000',
                'EMEL' => 'pelajar' . $suffix . '@example.com',
                'PEKERJAAN' => 'PELAJAR',
                'PENDAPATAN' => 0,
                'STATUS_PEKERJAAN' => 'TIDAK BEKERJA',
                'ALAMAT_TETAP' => '1 JALAN UJIAN',
                'ALAMAT_SURAT_MENYURAT' => '1 JALAN UJIAN',
                'NAMA_WARIS' => 'WARIS UJIAN',
                'HUBUNGAN_WARIS' => 'IBU',
                'TEL_BIMBIT_WARIS' => '0100000001',
                'PEKERJAAN_WARIS' => 'GURU',
            ]], JSON_THROW_ON_ERROR)),
            '999999999999' => new Response(503),
            // 000000000000 and other unknown ICs are unregistered.
            default => new Response(200, [], '{"data":null}'),
        };

        return new Client(['handler' => HandlerStack::create(new MockHandler([$response]))]);
    }

    public function semak(Request $request)
    {
        //using api smoku
        $request->validate([
            'no_kp' => ['required', 'digits:12'],
        ]);

        $nokp_in = $request->no_kp;
        $user = User::where('no_kp', $nokp_in)->first();

        if (!$user) 
        {
            $headers = [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer knhnxYoATGLiN5WxErU6SVVw8c9xhw09vQ3KRPkOtcH3O0CYh21wDA4CsypX',
            ];
            $client = $this->jkmClient($nokp_in);
            $url = 'https://oku.jkm.gov.my/api/oku/' . $request->no_kp;
            // $url = 'https://oku-staging.jkm.gov.my/api/oku/' . $request->no_kp;
            try {
                $guzzleRequest = $client->get($url, ['headers' => $headers]);
            } catch (GuzzleException $e) {
                Log::warning('JKM API request failed', [
                    'no_kp' => $request->no_kp,
                    'message' => $e->getMessage(),
                ]);
                return redirect()->route('login')
                    ->with('message', 'Perkhidmatan JKM tidak dapat dicapai. Sila cuba lagi.');
            }

            $response = $guzzleRequest->getBody()->getContents();
            $status = $guzzleRequest->getStatusCode();

            if ($status !== 200 || $response === '') {
                Log::warning('JKM API non-200 response', [
                    'no_kp' => $request->no_kp,
                    'status' => $status,
                ]);
                return redirect()->route('login')
                    ->with('message', 'Maklumat JKM tidak dapat diambil. Sila cuba lagi.');
            }

            // Parse the JSON string
            try {
                $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                Log::warning('JKM API invalid JSON', [
                    'no_kp' => $request->no_kp,
                    'message' => $e->getMessage(),
                ]);
                return redirect()->route('login')
                    ->with('message', 'Maklumat JKM tidak sah. Sila cuba lagi.');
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

                $smoku = Smoku::where('no_kp', $no_kp)->first();
                $id =  $smoku->id;
                $no_kp =  $smoku->no_kp;
                $smoku_id = $request->session()->put('id',$id);
                $no_kp = $request->session()->put('no_kp',$no_kp);


                return redirect()->route('semaksyarat')->with($smoku_id,$no_kp)
                ->with('message', $nokp_in. ' Sah sebagai OKU berdaftar dengan JKM.');

            } else {

                return redirect()->route('login')
                ->with('message', $nokp_in. ' Bukan OKU yang berdaftar dengan JKM.');
            }

        }
        else{
            return redirect()->route('login')->with('message',  ' Maklumat pendaftaran '.$nokp_in.' telah wujud.');
        } 
        
        /*
        $request->validate([
            'no_kp' => ['required', 'string'],
            
        ]);

        $nokp_smoku=Smoku::where('no_kp', '=', $request->no_kp)
        ->first();
            
            if ($nokp_smoku != null) {
                
                $nokp_in = $request->no_kp;
                $smoku = Smoku::where('no_kp', $nokp_in)->first();
                $id =  $smoku->id;
                $no_kp =  $smoku->no_kp;
                $smoku_id = $request->session()->put('id',$id);
                $no_kp = $request->session()->put('no_kp',$no_kp);
                return redirect()->route('semaksyarat')->with($smoku_id,$no_kp)
                ->with('message', $nokp_in. ' SAH SEBAGAI OKU BERDAFTAR DENGAN JKM');
            } else {

                $nokp_in = $request->no_kp;
                return redirect()->route('login')
                ->with('message', $nokp_in. ' BUKAN OKU YANG BERDAFTAR DENGAN JKM');
            }
            
        */
    }
}
