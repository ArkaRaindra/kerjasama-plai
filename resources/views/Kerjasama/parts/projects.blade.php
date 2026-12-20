@php
    $projects = \App\Models\Kerjasama::query()->publik()->with('mitra')
        ->orderByDesc('tanggal_mulai')->orderByDesc('id')
        ->when(isset($projectLimit), fn ($query) => $query->take($projectLimit))
        ->get();
@endphp
@if ($projects->isEmpty())
    <x-portal.empty-state title="Belum ada project yang dipublikasikan"
        message="Implementasi, tahapan, dan luaran kerja sama akan ditampilkan setelah diverifikasi dan diterbitkan pengelola."
        icon="briefcase" />
@else
    <div class="ks-grid ks-grid-three">
        @foreach ($projects as $project)
            <x-portal.info-card :icon="'briefcase'" :title="$project->judul" :text="$project->ringkasan"
                :eyebrow="trim(($project->mitra?->nama ?? '').' · '.$project->statusLabel(), ' ·')"
                :url="route('project.detail', $project->slug)" link-label="Lihat detail project" tone="navy" />
        @endforeach
    </div>
@endif
