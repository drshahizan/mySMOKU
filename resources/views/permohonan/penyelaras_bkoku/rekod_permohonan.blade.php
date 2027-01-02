<x-default-layout>
    <style>
        .bk-history { --purple:#531b80; overflow-wrap:anywhere; }
        .bk-history .card { padding:clamp(1rem,2vw,2rem); border:1px solid #e7e3ee; border-radius:1rem; min-width:0; }
        .bk-history h2 { font-size:1.35rem; margin-bottom:1.4rem; }
        .bk-history i { color:var(--purple); }
        .bk-history .summary, .bk-history .columns { display:grid; gap:1.5rem; }
        .bk-history .summary { grid-template-columns:repeat(auto-fit,minmax(min(100%,14rem),1fr)); }
        .bk-history dt, .bk-history time { font-weight:500; color:#58637a; }
        .bk-history dd { margin:.35rem 0 0; font-weight:600; }
        .bk-history .columns { grid-template-columns:minmax(18rem, 1fr) minmax(0, 2fr); align-items:start; }
        .bk-history .event { width:100%; display:flex; align-items:center; gap:1rem; padding:1rem; background:white; border:1px solid transparent; border-radius:.8rem; text-align:left; position:relative; color:#19243d; }
        .bk-history .event:hover { background:#f9f7fc; }
        .bk-history .edit-returned { align-self:flex-start; margin:.5rem 0 .5rem 3rem; background:var(--purple); color:white; }
        .bk-history .edit-returned:hover { background:#40135f; color:white; }
        .bk-history .edit-returned i { color:inherit; }
        .bk-history .event[aria-pressed=true] { background:#f6f1fb; border-color:#d8c2ef; color:var(--purple); }
        .bk-history .event::before { content:""; width:1rem; height:1rem; flex:none; border-radius:50%; background:var(--dot); box-shadow:0 0 0 4px white; z-index:1; }
        .bk-history .event:not(:last-child)::after { content:""; position:absolute; left:calc(1.5rem - 1px); top:50%; height:100%; border-left:2px solid #e6dcf1; }
        .bk-history time { display:block; font-size:.94rem; margin-top:.25rem; }
        .bk-history .item { display:flex; align-items:center; gap:1rem; padding:1.2rem; border:1px solid #e7e3ee; border-radius:.7rem; margin-top:.8rem; font-weight:600; color:#195eb7; }
        .bk-history .item:hover { background:#f8f5fc; }
        .bk-history .item i:first-child { width:1.3rem; text-align:center; }
        .bk-history .item i:last-child { margin-left:auto; }
        .bk-history .detail { background:#f8f6fb; border-radius:.75rem; padding:1.25rem; margin-bottom:1.5rem; }
        @media(max-width:850px) { .bk-history .columns { grid-template-columns:1fr; } }
    </style>
    @php
        $namaStatus = fn ($kod) => ucwords(strtolower($status[$kod] ?? 'Tiada Status'));
        $warna = [1=>'#7339ea',2=>'#176be7',3=>'#e955ae',4=>'#ffc700',5=>'#d75b50',
            6=>'#32b873',7=>'#f1416c',8=>'#0ca5af',9=>'#777',10=>'#488bcd'];
        $aktif = $kronologi->firstWhere('id', request('rekod')) ?? $kronologi->first();
    @endphp
    <div class="bk-history">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
            <h1 class="fs-3 mb-0">Sejarah Permohonan</h1>
            <a href="{{ route('bkoku.sejarah.permohonan') }}" class="btn btn-light-primary btn-sm">
                <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke Senarai
            </a>
        </div>
        <dl class="card summary mb-6">
            <div><dt>Nama Pelajar</dt><dd>{{ $smoku->nama }}</dd></div>
            <div><dt>ID Permohonan</dt><dd>{{ $permohonan->no_rujukan_permohonan }}</dd></div>
            <div><dt>Institusi</dt><dd>{{ $institusi->nama_institusi }}</dd></div>
            <div><dt>Status Terkini</dt><dd>{{ $namaStatus($permohonan->status) }}</dd></div>
        </dl>
        <div class="columns">
            <section class="card">
                <h2><i class="fas fa-history me-2" aria-hidden="true"></i> Kronologi Permohonan</h2>
                @forelse ($kronologi as $item)
                    <button type="button" class="event" style="--dot:{{ $warna[$item->status] ?? '#777' }}"
                            aria-pressed="{{ $aktif->id === $item->id ? 'true' : 'false' }}" aria-controls="rekod-{{ $item->id }}">
                        <span><strong>{{ $namaStatus($item->status) }}</strong>
                            <time>{{ $item->created_at?->format('d/m/Y H:i') ?? 'Tarikh tidak tersedia' }}</time>
                        </span>
                    </button>
                    @if ($loop->first && $bolehKemaskini && (int) $item->status === 5)
                        <a class="btn btn-sm edit-returned" href="{{ route('penyelaras.permohonan.baharu', $permohonan->smoku_id) }}">
                            <i class="fas fa-pen me-1" aria-hidden="true"></i> Kemaskini Permohonan
                        </a>
                    @endif
                @empty
                    Tiada rekod sejarah.
                @endforelse
            </section>
            <section class="card" id="saring">
                <h2><i class="fas fa-clipboard-list me-2" aria-hidden="true"></i> Maklumat Permohonan</h2>
                <dl class="summary mb-5">
                    <div><dt>No. Kad Pengenalan</dt><dd>{{ $smoku->no_kp }}</dd></div>
                    <div><dt>Tarikh Permohonan</dt><dd>{{ $permohonan->tarikh_hantar ? date('d/m/Y', strtotime($permohonan->tarikh_hantar)) : '-' }}</dd></div>
                    <div><dt>Sesi / Semester</dt><dd>{{ $akademik->sesi }} / {{ $akademik->sem_semasa }}</dd></div>
                    <div><dt>Nama Kursus</dt><dd>{{ $akademik->nama_kursus }}</dd></div>
                </dl>
                <div aria-live="polite">
                    @foreach ($kronologi as $item)
                        <div class="detail" id="rekod-{{ $item->id }}" @if ($aktif->id !== $item->id) hidden @endif>
                            <strong>{{ $namaStatus($item->status) }}</strong>
                            <time>{{ $item->created_at?->format('d/m/Y H:i') }}</time>
                            @if (in_array((int) $item->status, [4,5,8], true))
                                @include('permohonan.penyelaras_bkoku.papar_saringan', ['catatan' => $butiran[$item->id] ?? null])
                            @elseif (in_array((int) $item->status, [6,7], true))
                                @include('permohonan.penyelaras_bkoku.papar_kelulusan', ['kelulusan' => $butiran[$item->id] ?? null])
                            @endif
                        </div>
                    @endforeach
                </div>
                @include('permohonan.penyelaras_bkoku.papar_permohonan')
            </section>
        </div>
    </div>
    @include('permohonan.sekretariat.saringan._pratonton_saringan')
    <script>
        (() => {
            const events = document.querySelectorAll('.bk-history .event');
            events.forEach(button => button.addEventListener('click', () => {
                events.forEach(event => {
                    event.setAttribute('aria-pressed', String(event === button));
                    document.getElementById(event.getAttribute('aria-controls')).hidden = event !== button;
                });
                if (window.matchMedia('(max-width:850px)').matches) {
                    document.getElementById('saring').scrollIntoView({block:'center'});
                }
            }));
        })();
    </script>
</x-default-layout>
