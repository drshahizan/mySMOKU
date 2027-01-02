<x-default-layout>
    <style>
        .claim-log { color:#19243d; overflow-wrap:anywhere; }
        .claim-log .card { padding:clamp(1rem,2vw,2rem); border:1px solid #e7e3ee; border-radius:1rem; min-width:0; }
        .claim-log .panels { display:grid; grid-template-columns:minmax(17rem,1fr) minmax(0,2fr); gap:1.5rem; align-items:start; }
        .claim-log dl { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,15rem),1fr)); gap:1.3rem; }
        .claim-log dt,.claim-log time { color:#58637a; font-weight:500; }
        .claim-log dd { margin:.35rem 0 0; font-weight:600; }
        .claim-log h2 { font-size:1.3rem; margin-bottom:1.3rem; }
        .claim-log h2 i { color:#531b80; margin-right:.5rem; }
        .claim-log .event { display:flex; align-items:center; gap:1rem; text-align:left; background:white; padding:1rem; border:1px solid transparent; border-radius:.8rem; }
        .claim-log .event:before { content:''; width:1rem; height:1rem; border-radius:50%; background:var(--dot); flex:none; }
        .claim-log .event:hover,.claim-log .event[aria-pressed=true] { background:#f6f1fb; border-color:#d8c2ef; color:#531b80; }
        .claim-log table { width:100%; }
        .claim-log .table :is(th,td),.claim-log .maklumat2 td { padding:.8rem !important; }
        .claim-log th { background:#390060; color:white; }
        .claim-log .text-right { text-align:right; white-space:nowrap; }
        .claim-log .maklumat2 { background:#f8f6fb; }
        @media(max-width:850px){ .claim-log .panels { grid-template-columns:1fr; } }
    </style>
    @php
        $warna = [1=>'#7239ea',2=>'#1971ed',3=>'#ee59b5',5=>'#d75b4d',6=>'#45bf82',7=>'#f1416c',8=>'#0ba4af'];
        $label = fn ($kod) => ucwords(strtolower($status->get($kod, 'Tidak tersedia')));
        $aktif = $sejarah->firstWhere('id', request('rekod')) ?? $sejarah->first();
    @endphp
    <div class="claim-log">
        <div class="d-flex align-items-center justify-content-between mb-5">
            <h1 class="fs-3">Sejarah Tuntutan</h1>
            <a href="{{ route('bkoku.sejarah.tuntutan') }}" class="btn btn-light-primary btn-sm">← Kembali ke Senarai</a>
        </div>
        <dl class="card mb-6">
            <div><dt>Nama Pelajar</dt><dd>{{ $smoku->nama }}</dd></div>
            <div><dt>ID Tuntutan</dt><dd>{{ $tuntutan->no_rujukan_tuntutan }}</dd></div>
            <div><dt>Institusi</dt><dd>{{ $akademik->nama_institusi }}</dd></div>
            <div><dt>Status Terkini</dt><dd>{{ $label($tuntutan->status) }}</dd></div>
        </dl>
        <div class="panels">
            <section class="card">
                <h2><i class="fas fa-history"></i>Kronologi Tuntutan</h2>
                @forelse ($sejarah as $event)
                    <button type="button" class="event" style="--dot:{{ $warna[$event->status] ?? '#777' }}"
                            aria-pressed="{{ $event->id == $aktif->id ? 'true' : 'false' }}" aria-controls="claim-event"
                            data-screening="{{ in_array($event->status, [5,6,7,8]) ? 1 : 0 }}">
                        <span><strong>{{ $label($event->status) }}</strong>
                            <time class="d-block mt-1">{{ $event->created_at?->format('d/m/Y H:i') }}</time>
                        </span>
                    </button>
                @empty
                    Tiada rekod sejarah.
                @endforelse
            </section>
            <section class="card">
                @include('tuntutan.penyelaras_bkoku.papar_tuntutan')
                @if ($saringan)
                    <div id="claim-screening" hidden>
                        @include('tuntutan.penyelaras_bkoku.papar_saringan')
                    </div>
                @endif
            </section>
        </div>
    </div>
    <script>
        (() => {
            const events = document.querySelectorAll('.claim-log .event');
            const screening = document.getElementById('claim-screening');
            function selectEvent(button) {
                events.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
                document.getElementById('claim-event').textContent = button.querySelector('strong').textContent
                    + ' · ' + button.querySelector('time').textContent;
                if (screening) screening.hidden = button.dataset.screening !== '1';
            }
            events.forEach(button => {
                button.addEventListener('click', () => selectEvent(button));
                if (button.getAttribute('aria-pressed') === 'true') selectEvent(button);
            });
        })();
    </script>
</x-default-layout>
