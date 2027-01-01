<x-default-layout>
    @php
        $kategori = [
            'UA' => ['BKOKU UA', 'Universiti Awam'],
            'POLI' => ['BKOKU POLI', 'Politeknik'],
            'KK' => ['BKOKU KK', 'Kolej Komuniti'],
            'IPTS' => ['BKOKU IPTS', 'Institusi Pengajian Tinggi Swasta'],
            'P' => ['PPK', 'Program Pendidikan Khas'],
        ];
        $status = [
            0 => ['Keseluruhan', 'list-ol', '#787878'],
            1 => ['Draf', 'file-alt', '#7239ea'],
            2 => ['Baharu', 'file-medical', '#186ee6'],
            3 => ['Sedang Disaring', 'clipboard-list', '#ea40ac'],
            4 => ['Disokong', 'clipboard-check', '#ffc700'],
            5 => ['Dikembalikan', 'undo', '#d75b50'],
            8 => ['Dibayar', 'money-bill-wave', '#0ca1ab'],
            6 => ['Layak', 'user-check', '#50cd89'],
            7 => ['Tidak Layak', 'user-times', '#f1416c'],
        ];
    @endphp
    <style>
        #statistik { --ungu: #4b167b; padding: clamp(1rem, 2vw, 2rem); }
        #statistik .nav { gap: .5rem; padding: 1rem 0; border-bottom: 1px solid #e9e5ef; }
        #statistik .nav-link { padding: .75rem 1rem; color: #1866c5; font-weight: 600; border: 0; border-radius: .6rem; background: transparent; }
        #statistik .nav-link:hover { background: #f6f8fc; }
        #statistik .nav-link.active { color: var(--ungu); background: #f2ecfa; box-shadow: inset 0 -3px var(--ungu); }
        #statistik .tajuk { display: flex; align-items: center; gap: .7rem; margin: 1.7rem 0 1rem; }
        #statistik .tajuk::after { content: ""; height: 1px; flex: 1; background: #ebe6f0; }
        #statistik .tajuk i, #statistik h2 i { color: var(--ungu); }
        #statistik .grid-status { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; }
        #statistik .kad-status {
            display: grid; grid-template-columns: auto 1fr auto; align-items: center;
            gap: .25rem 1rem; padding: 1.1rem 1.3rem; background: white;
            border: 1px solid #e7e6ef; border-left: 4px solid var(--warna); border-radius: .85rem;
            box-shadow: 0 3px 10px #26134308; color: #19273d;
        }
        #statistik .kad-status:is(:focus-visible,:hover) { border-color: var(--warna); box-shadow: 0 4px 14px #26134314; }
        #statistik .simbol { grid-row: span 2; display: grid; place-items: center; width: 3.25rem; height: 3.25rem;
            border-radius: .85rem; background: #f5f6f9; background: color-mix(in srgb, var(--warna) 12%, white); color: var(--warna); font-size: 1.4rem; }
        #statistik .angka { grid-column: 2; font-size: 2rem; line-height: 1.2; font-variant-numeric: tabular-nums; }
        #statistik .pautan { grid-column: 3; grid-row: 1 / span 2; font-size: .9rem; font-weight: 600; color: #415978; }
        #statistik .pautan i { color: inherit; margin-left: .3rem; }
        #statistik [aria-busy=true] .angka { color: transparent; background: #edf0f5; width: 5rem; border-radius: .4rem; }
        @media(max-width: 1250px) { #statistik .pautan span { display: none; } }
        @media(max-width: 800px) { #statistik .grid-status { grid-template-columns: repeat(2,minmax(0,1fr)); } }
        @media(max-width: 560px) {
            #statistik .grid-status { grid-template-columns: 1fr; gap: .65rem; }
            #statistik .kad-status { padding: .8rem 1rem; }
            #statistik .nav-link { padding: .65rem; }
        }
    </style>
    <h1 class="fs-3 fw-bold mb-5">Laman Utama</h1>
    <section id="statistik" class="card" aria-labelledby="tajuk-statistik">
        <h2 id="tajuk-statistik" class="fw-bold"><i class="fas fa-chart-bar fs-2 me-2" aria-hidden="true"></i> Bilangan Permohonan dan Tuntutan</h2>
        <p class="text-gray-700 mb-0">Pilih kategori dan klik kad status untuk melihat senarai rekod.</p>
        <div class="nav" role="tablist" aria-label="Kategori pengajian">
            @foreach ($kategori as $kod => [$label, $nama])
                <button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $kod }}"
                    role="tab" data-bs-toggle="tab" data-bs-target="#panel-{{ $kod }}" aria-controls="panel-{{ $kod }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="alert alert-warning mt-4" role="alert" hidden>
            Statistik tidak dapat dimuatkan. <button type="button" class="btn btn-sm btn-light">Cuba lagi</button>
        </div>
        <div class="tab-content" aria-busy="true">
            @foreach ($kategori as $kod => [$label, $nama])
                <div id="panel-{{ $kod }}" class="tab-pane {{ $loop->first ? 'active show' : '' }}" role="tabpanel" aria-labelledby="tab-{{ $kod }}">
                    @foreach (['permohonan' => 'file-alt', 'tuntutan' => 'wallet'] as $jenis => $ikon)
                        <h3 class="tajuk fs-4"><i class="fas fa-{{ $ikon }}" aria-hidden="true"></i>{{ ucfirst($jenis) }} &middot; {{ $nama }}</h3>
                        <div class="grid-status">
                            @foreach ($status as $id => [$teks, $simbol, $warna])
                                <a class="kad-status" style="--warna: {{ $warna }}"
                                   href="{{ route(($id ? 'status' : 'keseluruhan').$kod.'.'.$jenis, !$id && $jenis === 'permohonan' && in_array($kod, ['POLI', 'KK', 'IPTS']) ? [] : ['status' => $id ?: '!=9']) }}">
                                    <i class="simbol fas fa-{{ $simbol }}" aria-hidden="true"></i>
                                    <span class="fw-semibold">{{ $teks }}</span>
                                    <strong class="angka" data-kategori="{{ $kod }}" data-jenis="{{ $jenis }}" data-status="{{ $id }}">&mdash;</strong>
                                    <span class="pautan"><span>Lihat rekod</span><i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
    <script>
        (() => {
            const panel = document.querySelector('#statistik .tab-content');
            const alertBox = document.querySelector('#statistik .alert');
            const format = new Intl.NumberFormat('ms-MY');
            async function muatStatistik() {
                alertBox.hidden = true;
                panel.setAttribute('aria-busy', 'true');
                try {
                    const response = await fetch(@json(route('sekretariat.statistik')), {
                        headers: { Accept: 'application/json' }
                    });
                    if (!response.ok) throw new Error(response.status);
                    const data = await response.json();
                    panel.querySelectorAll('.angka').forEach(el => {
                        const { kategori, jenis, status } = el.dataset;
                        el.textContent = format.format(data[kategori][jenis][status]);
                    });
                } catch {
                    alertBox.hidden = false;
                } finally {
                    panel.setAttribute('aria-busy', 'false');
                }
            }
            alertBox.querySelector('button').addEventListener('click', muatStatistik);
            muatStatistik();
        })();
    </script>
</x-default-layout>
