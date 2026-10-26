@props(['documents' => []])
<div class="document-table-wrap" role="region" aria-label="Daftar dokumen dan kebijakan biro" tabindex="0">
    <table class="document-table">
        <thead><tr><th scope="col">Nama Dokumen / Regulasi</th><th scope="col">Kategori</th><th scope="col">Format &amp; Ukuran</th><th scope="col">Edisi / Versi</th><th scope="col">Aksi</th></tr></thead>
        <tbody>
            @forelse ($documents as $document)
                <tr>
                    <th scope="row"><span class="document-title"><x-portal.icon :name="$document['format'] === 'PDF' ? 'file-type-pdf' : 'file-description'" />{{ $document['title'] }}</span></th>
                    <td data-label="Kategori"><span class="biro-badge">{{ $document['category'] }}</span></td>
                    <td data-label="Format &amp; Ukuran" class="document-format">{{ $document['format'] }} @if (!empty($document['size']))<span>({{ $document['size'] }})</span>@endif</td>
                    <td data-label="Edisi / Versi" class="document-edition">{{ $document['edition'] ?? '—' }}</td>
                    <td data-label="Aksi">
                        @if (!empty($document['url']))
                            <a href="{{ $document['url'] }}" class="document-download" download><x-portal.icon name="download" /> Unduh</a>
                        @else
                            <span class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#F1F5F9] px-5 py-2.5 text-[12px] font-semibold text-[#64748B] dark:bg-[#0B2233] dark:text-[#94A3B8]">Belum tersedia</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada dokumen yang dipublikasikan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
