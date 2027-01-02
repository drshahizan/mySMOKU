<h2><i class="fas fa-file-alt"></i>Maklumat Tuntutan</h2>
<dl>
    <div><dt>No. Kad Pengenalan</dt><dd>{{ $smoku->no_kp }}</dd></div>
    <div><dt>Tarikh Tuntutan</dt><dd>{{ $tuntutan->created_at?->format('d/m/Y') }}</dd></div>
    <div><dt>Tahun Pengajian / Sesi</dt><dd>{{ $tuntutan->sesi }} / {{ $tuntutan->semester }}</dd></div>
    <div><dt>Nama Kursus</dt><dd>{{ $akademik->nama_kursus }}</dd></div>
    <div><dt>Peringkat Pengajian</dt><dd>{{ $akademik->peringkat }}</dd></div>
    <div><dt>Status Penajaan</dt><dd>{{ $akademik->nama_penaja ? 'Ditaja ('.($akademik->nama_penaja == 99 ? $akademik->penaja_lain : $akademik->penaja).')' : 'Tidak Ditaja' }}</dd></div>
</dl>
<div id="claim-event" class="bg-light-primary rounded p-4 my-5 fw-bold" aria-live="polite">{{ $label($tuntutan->status) }}</div>
<h2><i class="fas fa-folder-open"></i>Dokumen Tuntutan</h2>
@include('tuntutan.penyelaras_bkoku.keputusan_peperiksaan')
@if ($tuntutan_item->isNotEmpty())
    <div class="table-responsive mt-4">
        <table class="table table-bordered">
            <thead><tr><th>Item</th><th>No. Resit</th><th>Perihal</th></tr></thead>
            <tbody>
                @foreach ($tuntutan_item as $item)
                    <tr>
                        <td>
                            @if ($item->resit)
                                <button type="button" class="btn btn-link p-0" data-copy="{{ asset('assets/dokumen/tuntutan/'.$item->resit) }}">{{ $item->jenis_yuran }}</button>
                            @else
                                {{ $item->jenis_yuran }}
                            @endif
                        </td>
                        <td>{{ $item->no_resit }}</td><td>{{ $item->nota_resit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
