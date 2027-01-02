@foreach ([
    ['bkoku.papar.maklumat.diri', 'profil', 'user', 'Maklumat Profil Diri'],
    ['bkoku.papar.maklumat.akademik', 'profil', 'graduation-cap', 'Maklumat Akademik'],
    ['bkoku.papar.salinan.dokumen', 'dokumen', 'file-alt', 'Salinan Dokumen'],
] as [$laluan, $jenis, $ikon, $label])
    <a class="item" href="{{ route($laluan, $permohonan->id) }}" data-pratonton="{{ $jenis }}"
       aria-controls="pratonton-saringan" aria-expanded="false">
        <i class="fas fa-{{ $ikon }}" aria-hidden="true"></i>{{ $label }}
        <i class="fas fa-chevron-right" aria-hidden="true"></i>
    </a>
@endforeach
