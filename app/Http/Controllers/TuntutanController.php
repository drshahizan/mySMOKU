<?php

namespace App\Http\Controllers;

use App\Rules\DokumenUpload;

use App\Mail\TuntutanHantar;
use App\Models\Tuntutan;
use App\Models\TuntutanItem;
use App\Models\Permohonan;
use App\Services\PermohonanSemula;
use App\Models\Smoku;
use App\Models\SejarahTuntutan;
use App\Models\Akademik;
use App\Models\EmelKemaskini;
use App\Models\InfoIpt;
use App\Models\Peperiksaan;
use App\Models\SaringanTuntutan;
use App\Models\User;
use Carbon\Carbon;
use DateInterval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Calculation\DateTimeExcel\Month;

class TuntutanController extends Controller
{
    public function tuntutanBaharu()
    {   
        $smoku_id = Smoku::where('no_kp', Auth::user()->no_kp)->first();
        $akademik = Akademik::join('bk_info_institusi','bk_info_institusi.id_institusi','=','smoku_akademik.id_institusi')
        ->where('smoku_id',$smoku_id->id)
        ->where('status',1)
        ->first();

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

        if (PermohonanSemula::dalamTajaan($akademik, $permohonan)) {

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

            $editId = request()->query('tuntutan_id');
            $query = Tuntutan::where('smoku_id', $smoku_id->id)
                ->where('permohonan_id', $permohonan->id)
                ->whereNull('data_migrate');

            if ($editId !== null) {
                abort_unless(is_string($editId) && ctype_digit($editId), 404);
                $tuntutan = $query->whereIn('status', [1, 5])->findOrFail($editId);
            } else {
                $tuntutan = $query->latest('id')->first();
            }

            if ($tuntutan && !in_array((int) $tuntutan->status, [1, 2, 3, 4, 5], true)) {
                $tuntutan = null;
            }

            //semak keputusan    
            if ($currentDate <= $semesterEndDate ) {
                // semak dah upload result ke belum
                $result = Peperiksaan::where('permohonan_id', $permohonan->id)
                ->where('sesi', $previousSesi)
                ->where('semester', $sesiLepas)
                ->first();
                if(!$result && !$tuntutan && $sesiLepas != 'Tiada'){
                    return redirect()->route('kemaskini.keputusan')->with('error', 'Sila kemaskini keputusan peperiksaan semester lepas terlebih dahulu.');
                }elseif($result && $result->pengesahan_rendah== 1){
                    return redirect()->route('kemaskini.keputusan')->with('error', 'Keputusan peperiksaan dalam semakan.');

                }

            }
            else
            {
                return back()->with('sem', 'Tamat pengajian.');
            }

            // Retrieve amount ews // penerima biasiswa sedia ada, amaun masih 2400
            if ($akademik->sumber_biaya == 1){
                $amaun = DB::table('bk_jumlah_tuntutan')->where('program', 'BKOKU')->where('jenis', 'Wang Saku')->where('semester', 'B')->first();
            } else{
                $amaun = DB::table('bk_jumlah_tuntutan')->where('program', 'BKOKU')->where('jenis', 'Wang Saku')->first();
            }
            
            return view('tuntutan.pelajar.tuntutan_baharu', compact('permohonan', 'tuntutan','akademik','smoku_id','amaun', 'currentSesi', 'sesiSemasa'));
                
        } else if ($permohonan && $permohonan->status !=6) {

            return redirect()->route('pelajar.dashboard')->with('permohonan', 'Permohonan anda masih dalam semakan.');
        } else {

            return redirect()->route('pelajar.dashboard')->with('permohonan', 'Sila hantar permohonan terlebih dahulu.');
        }
    }

    //TK GUNA DAH
    public function simpanTuntutan(Request $request)
    {   
        $resitRules = DokumenUpload::rules('nullable|file|mimes:pdf,jpg,jpeg,png');
        $request->validate([
            'resit' => 'sometimes|array',
            'resit.*' => $resitRules,
        ]);

        $smoku_id = Smoku::where('no_kp',Auth::user()->no_kp)->first();
        $request->validate(['sesi' => 'required|string', 'semester' => 'required|integer', 'tuntutan_id' => 'sometimes|required|integer|min:1']);
        $permohonan = PermohonanSemula::terkini($smoku_id->id);
        abort_unless($permohonan, 403);
        $tuntutan = PermohonanSemula::simpanTuntutan($permohonan, $request->sesi, $request->semester, ['yuran' => '1'], false, $request->input('tuntutan_id'));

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
                'smoku_id' => $smoku_id->id,
                'status'   => '1',
            ]
        );
            
        return redirect()->route('tuntutan.baharu', ['tuntutan_id' => $tuntutan->id])->with('message', 'simpan.');
    }

    public function hantarTuntutan(Request $request)
    {   
        $smoku_id = Smoku::where('no_kp',Auth::user()->no_kp)->first();
        $request->validate([
            'tuntutan_id' => 'sometimes|required|integer|min:1',
            'sesi' => 'required|string',
            'semester' => 'required|integer',
            'amaun_wang_saku' => 'required|numeric|min:0',
        ]);
        $permohonan = PermohonanSemula::terkini($smoku_id->id);
        abort_unless($permohonan, 403);
        PermohonanSemula::simpanTuntutan($permohonan, $request->sesi, $request->semester, [
            'wang_saku' => '1',
            'amaun_wang_saku' => $request->amaun_wang_saku,
            'jumlah' => $request->amaun_wang_saku,
        ], true, $request->input('tuntutan_id'));

        // === Emel Pemberitahuan ===
        $catatan = "Tuntutan";
        $emel = EmelKemaskini::where('emel_id',14)->first();
        Mail::to($smoku_id->email)->send(new TuntutanHantar($catatan,$emel));
        
        return redirect()->route('pelajar.dashboard')->with('message', 'Tuntutan anda telah dihantar.');
    }

    public function sejarahTuntutan()
    {
        $smoku_id = Smoku::where('no_kp', Auth::user()->no_kp)->first();

        $akademik = Akademik::join('bk_info_institusi','bk_info_institusi.id_institusi','=','smoku_akademik.id_institusi')
        ->where('smoku_id',$smoku_id->id)
        ->where('status',1)
        ->first();

        $institusi = InfoIpt::where('id_institusi', $akademik->id_institusi)->first();   

        if ($smoku_id) {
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

            if ($permohonan) {
                $tuntutan = Tuntutan::orderBy('id', 'desc')->where('tuntutan.status', '!=', '4')
                    ->where('tuntutan.smoku_id', '=', $smoku_id->id)
                    ->where('tuntutan.permohonan_id', '=', $permohonan->id)
                    ->get();

                return view('tuntutan.pelajar.sejarah_tuntutan',compact('tuntutan','institusi'));    

            } 
            else {
                return redirect()->route('pelajar.dashboard')->with('permohonan', 'Sila hantar permohonan terlebih dahulu.');
            }
        }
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
           
        return redirect()->route('pelajar.dashboard')->with('permohonan', 'Tuntutan telah dibatalkan.');      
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
        
        return redirect()->route('pelajar.sejarah.tuntutan');     
    }

    public function deleteItemTuntutan($id)
    {
        $tuntutan_item = TuntutanItem::where('id', $id)->first();

        if ($tuntutan_item) {
            DB::table('tuntutan_item')->where('id',$tuntutan_item->id)->delete();
        } 
        
        return back();
    }
}
