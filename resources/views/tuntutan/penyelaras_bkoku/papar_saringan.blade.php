<h2 class="mt-7"><i class="fas fa-calculator"></i>Pengiraan Tuntutan</h2>
<p class="text-gray-700">Maklumat saringan terkini bagi tuntutan ini.</p>
@php
    $status_tuntutan = $status->get($saringan->status, '-');
@endphp
@if($permohonan->program == "BKOKU" && $tuntutan->yuran == "1" && $tuntutan->wang_saku == "1")
   @php
        $yuran = 0;
        foreach ($tuntutan_item as $item){
            if($item['amaun'] == null){
                $item['amaun'] = 0;
                $yuran = $yuran + $item['amaun'];
            }
            else{
                $yuran = $yuran + $item['amaun'];
            }
        }

        if($tuntutan->amaun_wang_saku == null){
            $tuntutan->amaun_wang_saku = 0;
        }
        $jumlah = $yuran + $tuntutan->amaun_wang_saku;
        $baki_y = $baki_terdahulu - $jumlah;
    @endphp
    <div class="table-responsive">
        <table class="table">
            <thead>
            <tr>
                <th class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Jenis Tuntutan</th>
                <th class="th-yellow border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dituntut (RM)</th>
                <th class="th-yellow border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Baki (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Disokong (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Baki (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dibayar (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Baki (RM)</th>
            </tr>
            </thead>
            <tbody>
            <tr class="font-weight-bolder font-size-lg">
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest">Yuran Pengajian</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($yuran, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($baki_y, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->yuran_disokong, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->yuran_disokong, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->yuran_dibayar, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->yuran_dibayar, 2)}}</td>
            </tr>
            <tr class="font-weight-bolder font-size-lg">
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest">Wang Saku</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->amaun_wang_saku, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format(0, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->wang_saku_disokong, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format(0, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->wang_saku_dibayar, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format(0, 2)}}</td>
            </tr>
            </tbody>
        </table>
        <table class="maklumat2">
            <tr>
                <td>Jumlah tuntutan yang disokong (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->yuran_disokong + $tuntutan->wang_saku_disokong, 2)}}</td>
            </tr>
            <tr>
                <td>Jumlah tuntutan yang dibayar (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->yuran_dibayar + $tuntutan->wang_saku_dibayar, 2)}}</td>
            </tr>
            <tr>
                <td>Catatan</td>
                <td>:</td>
                <td>{{$saringan->catatan}}</td>
            </tr>
            <tr>
                <td>Keputusan Akhir</td>
                <td>:</td>
                <td>{{ucwords(strtolower($status_tuntutan))}}</td>
            </tr>
        </table>
    </div>
@elseif($permohonan->program == "BKOKU" && $tuntutan->yuran == NULL)
    @php
        if($tuntutan->amaun_wang_saku == null){
            $tuntutan->amaun_wang_saku = 0;
        }
        $jumlah = $tuntutan->amaun_wang_saku;
    @endphp
    <div class="table-responsive">
        <table class="table">
            <thead>
            <tr>
                <th class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Jenis Tuntutan</th>
                <th class="th-yellow border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dituntut (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Disokong (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dibayar (RM)</th>
            </tr>
            </thead>
            <tbody>
            <tr class="font-weight-bolder font-size-lg">
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest">Wang Saku</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->amaun_wang_saku, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->wang_saku_disokong, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->wang_saku_dibayar, 2)}}</td>
            </tr>
            </tbody>
        </table>
        <table class="maklumat2">
            <tr>
                <td>Jumlah tuntutan yang disokong (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->wang_saku_disokong, 2)}}</td>
            </tr>
            <tr>
                <td>Jumlah tuntutan yang dibayar (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->wang_saku_dibayar, 2)}}</td>
            </tr>
            <tr>
                <td>Catatan</td>
                <td>:</td>
                <td>{{$saringan->catatan}}</td>
            </tr>
            <tr>
                <td>Keputusan Akhir</td>
                <td>:</td>
                <td>{{ucwords(strtolower($status_tuntutan))}}</td>
            </tr>
        </table>
    </div>
@elseif($permohonan->program == "BKOKU" && $tuntutan->wang_saku == NULL)
    @php
        $yuran = 0;
        foreach ($tuntutan_item as $item){
            if($item['amaun'] == null){
                $item['amaun'] = 0;
                $yuran = $yuran + $item['amaun'];
            }
            else{
                $yuran = $yuran + $item['amaun'];
            }
        }
        $jumlah = $yuran;
        $baki_y = $baki_terdahulu - $jumlah;
    @endphp
    <div class="table-responsive">
        <table class="table">
            <thead>
            <tr>
                <th class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Jenis Tuntutan</th>
                <th class="th-yellow border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dituntut (RM)</th>
                <th class="th-yellow border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Baki (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Disokong (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Baki (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dibayar (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Baki (RM)</th>
            </tr>
            </thead>
            <tbody>
            <tr class="font-weight-bolder font-size-lg">
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest">Yuran Pengajian</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($yuran, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($baki_y, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->yuran_disokong, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->baki_disokong, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->yuran_dibayar, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->baki_dibayar, 2)}}</td>
            </tr>
            </tbody>
        </table>
        <table class="maklumat2">
            <tr>
                <td>Jumlah tuntutan yang disokong (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->yuran_disokong, 2)}}</td>
            </tr>
            <tr>
                <td>Jumlah tuntutan yang dibayar (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->yuran_dibayar, 2)}}</td>
            </tr>
            <tr>
                <td>Catatan</td>
                <td>:</td>
                <td>{{$saringan->catatan}}</td>
            </tr>
            <tr>
                <td>Keputusan Akhir</td>
                <td>:</td>
                <td>{{ucwords(strtolower($status_tuntutan))}}</td>
            </tr>
        </table>
    </div>
@elseif($permohonan->program == "PPK")
    @php
        if($tuntutan->amaun_wang_saku == null){
            $tuntutan->amaun_wang_saku = 0;
        }
        $jumlah = $tuntutan->amaun_wang_saku;
    @endphp
    <div class="table-responsive">
        <table class="table">
            <thead>
            <tr>
                <th class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Jenis Tuntutan</th>
                <th class="th-yellow border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dituntut (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Disokong (RM)</th>
                <th class="th-green border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest bold white">Dibayar (RM)</th>
            </tr>
            </thead>
            <tbody>
            <tr class="font-weight-bolder font-size-lg">
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest">Wang Saku</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->amaun_wang_saku, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->wang_saku_disokong, 2)}}</td>
                <td class="border-top-0 pr-0 py-4 font-size-h6 font-weight-boldest text-right">{{number_format($tuntutan->wang_saku_dibayar, 2)}}</td>
            </tr>
            </tbody>
        </table>
        <table class="maklumat2">
            <tr>
                <td>Jumlah tuntutan yang disokong (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->wang_saku_disokong, 2)}}</td>
            </tr>
            <tr>
                <td>Jumlah tuntutan yang dibayar (RM)</td>
                <td>:</td>
                <td>{{number_format($tuntutan->wang_saku_dibayar, 2)}}</td>
            </tr>
            <tr>
                <td>Catatan</td>
                <td>:</td>
                <td>{{$saringan->catatan}}</td>
            </tr>
            <tr>
                <td>Keputusan Akhir</td>
                <td>:</td>
                <td>{{ucwords(strtolower($status_tuntutan))}}</td>
            </tr>
        </table>
    </div>
@endif
