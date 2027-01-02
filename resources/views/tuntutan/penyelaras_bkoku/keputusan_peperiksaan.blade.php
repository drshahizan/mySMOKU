@unless ($previewOnly ?? false)
    <details class="border rounded p-4">
        <summary class="fw-bold text-primary" style="cursor:pointer">Keputusan Peperiksaan</summary>
        @forelse ($peperiksaan as $exam)
            <div class="d-flex flex-wrap align-items-center justify-content-between border-top mt-3 pt-3">
                <span>{{ $exam->sesi }} · Sesi {{ $exam->semester }} · {{ $exam->cgpa }}</span>
                @if ($exam->kepPeperiksaan)
                    <button type="button" class="btn btn-sm btn-light-primary" data-copy="{{ asset('assets/dokumen/peperiksaan/'.$exam->kepPeperiksaan) }}">Papar</button>
                @else
                    Tiada salinan
                @endif
            </div>
        @empty
            <p class="mt-3 mb-0">Tiada keputusan peperiksaan.</p>
        @endforelse
    </details>
@endunless
<dialog id="claim-preview" aria-labelledby="preview-title" style="width:min(95vw,1100px);border:none;border-radius:1rem;padding:1rem">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 id="preview-title" style="margin:0">Pratonton Dokumen</h2>
        <button type="button" class="btn btn-sm btn-light" onclick="this.closest('dialog').close()">Tutup</button>
    </div>
    <iframe title="Salinan dokumen" style="width:100%;height:75vh;border:0"></iframe>
</dialog>
<style>#claim-preview::backdrop { background:rgba(22,13,39,.55); }</style>
<script>
    (() => {
        const dialog = document.getElementById('claim-preview');
        const frame = dialog.querySelector('iframe');
        document.addEventListener('click', event => {
            const button = event.target.closest('button[data-copy]');
            if (!button) return;
            frame.src = button.dataset.copy;
            dialog.showModal();
        });
        dialog.addEventListener('close', () => frame.removeAttribute('src'));
    })();
</script>
