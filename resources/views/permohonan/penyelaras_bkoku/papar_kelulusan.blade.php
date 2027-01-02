@if ($kelulusan)
    <dl class="summary mt-4 mb-0">
        <div><dt>No. Mesyuarat</dt><dd>{{ $kelulusan->no_mesyuarat ?: '-' }}</dd></div>
        <div><dt>Tarikh Mesyuarat</dt><dd>{{ $kelulusan->tarikh_mesyuarat ? date('d/m/Y', strtotime($kelulusan->tarikh_mesyuarat)) : '-' }}</dd></div>
        <div><dt>Keputusan</dt><dd>{{ $kelulusan->keputusan ?: '-' }}</dd></div>
        <div><dt>Catatan</dt><dd>{{ $kelulusan->catatan ?: '-' }}</dd></div>
    </dl>
@else
    <p class="mt-3 mb-0">Butiran mesyuarat tidak tersedia untuk rekod ini.</p>
@endif
