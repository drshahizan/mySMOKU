@if ((int) $item->status === 4)
    <p class="mt-3 mb-0">Maklumat profil diri, maklumat akademik dan salinan dokumen lengkap.</p>
@elseif ((int) $item->status === 5)
    <h3 class="fs-6 mt-4">Sebab Dikembalikan</h3>
    @forelse (array_filter([
        'Maklumat Profil Diri' => $catatan?->catatan_profil_diri,
        'Maklumat Akademik' => $catatan?->catatan_akademik,
        'Salinan Dokumen' => $catatan?->catatan_salinan_dokumen,
    ]) as $bahagian => $nota)
        <div class="mt-3 fw-semibold">{{ $bahagian }}</div>
        <div>{{ trim($nota, " ,\r\n") }}</div>
    @empty
        Catatan tidak tersedia untuk rekod ini.
    @endforelse
@else
    <dl class="summary mt-4">
        <div><dt>No. Baucer</dt><dd>{{ $permohonan->no_baucer ?: '-' }}</dd></div>
        <div><dt>Tarikh Baucer</dt><dd>{{ $permohonan->tarikh_baucer ? date('d/m/Y', strtotime($permohonan->tarikh_baucer)) : '-' }}</dd></div>
        <div><dt>Peringkat</dt><dd>{{ $akademik->peringkat }}</dd></div>
        <div><dt>Status Penajaan</dt><dd>{{ $akademik->nama_penaja ? 'Ditaja (' . $akademik->penaja . ')' : 'Tidak Ditaja' }}</dd></div>
    </dl>
    @php
        $amaun = static fn ($nilai) => is_numeric($nilai) ? number_format($nilai, 2) : '-';
        $baris = [];
        if ($permohonan->yuran || $permohonan->amaun_yuran || $permohonan->yuran_disokong || $permohonan->yuran_dibayar) {
            $baris['Yuran'] = [$permohonan->amaun_yuran, $permohonan->yuran_disokong, $permohonan->yuran_dibayar];
        }
        if ($permohonan->wang_saku || $permohonan->amaun_wang_saku || $permohonan->wang_saku_disokong || $permohonan->wang_saku_dibayar) {
            $baris['Wang Saku'] = [$permohonan->amaun_wang_saku, $permohonan->wang_saku_disokong, $permohonan->wang_saku_dibayar];
        }
    @endphp
    <div class="table-responsive">
        <table class="table align-middle text-end">
            <thead><tr><th class="text-start">Jenis Tuntutan</th><th>Dituntut (RM)</th><th>Disokong (RM)</th><th>Dibayar (RM)</th></tr></thead>
            <tbody>
                @foreach ($baris as $jenis => $nilai)
                    <tr>
                        <td class="text-start">{{ $jenis }}</td>
                        @foreach ($nilai as $wang)
                            <td>{{ $amaun($wang) }}</td>
                        @endforeach
                    </tr>
                @endforeach
                <tr class="fw-bold">
                    <td class="text-start">Jumlah</td>
                    @for ($i = 0; $i < 3; $i++)
                        @php($nilai = array_column($baris, $i))
                        <td>{{ $nilai && count(array_filter($nilai, 'is_numeric')) === count($nilai) ? $amaun(array_sum($nilai)) : '-' }}</td>
                    @endfor
                </tr>
                @if (isset($baris['Yuran']))
                    <tr>
                        <td class="text-start">Baki</td>
                        <td>{{ $amaun($permohonan->baki) }}</td>
                        <td>{{ $amaun($permohonan->baki_disokong) }}</td>
                        <td>{{ $amaun($permohonan->baki_dibayar) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endif
