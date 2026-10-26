{{--
    Renders the block list of a page content file (app/Content/pages/*.php).

    Every block is ['type' => ..., ...] and unknown types are skipped rather than
    throwing, so a content typo degrades to a missing section instead of a 500.
--}}
@php
    $headingComponent = ($content['appearance'] ?? null) === 'academic' ? 'portal.profile-heading' : 'portal.section-heading';
    $cardComponent = ($content['appearance'] ?? null) === 'academic' ? 'portal.profile-info-card' : 'portal.info-card';
@endphp
@foreach ($content['blocks'] ?? [] as $block)
    @php
        $type = $block['type'] ?? 'prose';
        $tone = $block['tone'] ?? 'light';
        $isDark = $tone === 'dark';
        $layout = $block['layout'] ?? 'grid';
        $hasBody = ($block['items'] ?? $block['steps'] ?? $block['documents'] ?? $block['faq'] ?? $block['stats'] ?? $block['members'] ?? $block['channels'] ?? $block['media'] ?? $block['gallery'] ?? $block['quote'] ?? $block['paragraphs'] ?? $block['bullets'] ?? $block['rows'] ?? []) !== []
            || in_array($type, ['news'], true);
    @endphp

    <section @if (! empty($block['id'])) id="{{ $block['id'] }}" @endif @class([
        'portal-content-enter px-4 py-10 sm:px-6 lg:px-12',
        'bg-[#F8FAFC] dark:bg-transparent' => ($block['surface'] ?? null) === 'muted',
    ])>
        <div class="mx-auto w-full max-w-[1280px]">
            @if (($block['heading'] ?? null) || ($block['label'] ?? null))
                <x-dynamic-component :component="$headingComponent" :label="$block['label'] ?? null" :title="$block['heading'] ?? null"
                    :description="$block['intro'] ?? null" :align="$block['align'] ?? 'left'"
                    :icon="$block['icon'] ?? null" />
            @endif

            @if (($block['heading'] ?? null) || ($block['intro'] ?? null))
                <div class="{{ $hasBody ? 'mt-8' : '' }}">
            @endif

                @if ($type === 'prose')
                    <x-portal.prose :paragraphs="$block['paragraphs'] ?? []" />

                    @if (! empty($block['bullets']))
                        <ul class="mt-6 flex flex-col gap-3">
                            @foreach ($block['bullets'] as $bullet)
                                <li class="flex items-start gap-3 border-l-2 border-[#FFB630] pl-4 text-[14px] leading-[23px] text-[#334155] dark:border-[#FFBA40] dark:text-[#C2C7CC]">
                                    <span>{{ $bullet }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif

                @if ($type === 'quote')
                    <x-portal.quote :text="$block['quote'] ?? ($block['text'] ?? '')"
                        :attribution="$block['attribution'] ?? null" :role="$block['role'] ?? null" />
                @endif

                @if ($type === 'cards')
                    @php $items = $block['items'] ?? []; @endphp
                    @if (count($items) > 0)
                        @if ($layout === 'zigzag')
                            <div class="flex flex-col gap-6">
                                @foreach ($items as $index => $item)
                                    @php $reverse = $index % 2 === 1; @endphp
                                    <div @class([
                                        'grid items-center gap-6 rounded-3xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] p-5 dark:border-[#1E3A52] sm:p-7 lg:grid-cols-2',
                                    ])>
                                        <div @class(['lg:order-2' => $reverse])>
                                            @if (! empty($item['icon']))
                                                <span class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#FEF3C7] text-[#B45309] dark:bg-[rgba(255,186,64,0.18)] dark:text-[#FFBA40]">
                                                    <x-portal.icon :name="$item['icon']" class="h-5 w-5" />
                                                </span>
                                            @endif
                                            <h3 class="text-[20px] font-semibold text-[#001E2E] dark:text-[#CEE5FF]">{{ $item['title'] }}</h3>
                                            @if (! empty($item['text']))
                                                <p class="mt-2 text-[14px] leading-6 text-[#475569] dark:text-[#C2C7CC]">{{ $item['text'] }}</p>
                                            @endif
                                            @if (! empty($item['url']))
                                                <a href="{{ $item['url'] }}" class="mt-4 inline-flex items-center gap-1.5 text-[13px] font-bold text-[#B45309] dark:text-[#FFBA40]">
                                                    {{ $item['linkLabel'] ?? 'Selengkapnya' }}
                                                    <x-portal.icon name="arrow-right" class="h-3.5 w-3.5" />
                                                </a>
                                            @endif
                                        </div>
                                        <div @class([
                                            'relative min-h-[140px] overflow-hidden rounded-2xl bg-[#0B2233] lg:min-h-[180px]',
                                            'lg:order-1' => $reverse,
                                        ])>
                                            <img src="{{ $item['image'] ?? asset('assets/narkoba/kampus.png') }}" alt=""
                                                class="h-full w-full object-cover opacity-60">
                                            <span class="absolute bottom-4 left-4 font-heading text-4xl font-bold text-white/25">
                                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($layout === 'featured')
                            @php
                                $featuredItem = $items[0];
                                $restItems = array_slice($items, 1);
                            @endphp
                            <div class="grid gap-4 lg:grid-cols-2">
                                <div class="lg:row-span-2">
                                    <x-dynamic-component :component="$cardComponent" :icon="$featuredItem['icon'] ?? null" :title="$featuredItem['title']"
                                        :text="$featuredItem['text'] ?? null" :url="$featuredItem['url'] ?? null"
                                        :link-label="$featuredItem['linkLabel'] ?? null"
                                        :tone="$featuredItem['tone'] ?? 'gold'" />
                                </div>
                                <div class="grid gap-4">
                                    @foreach ($restItems as $item)
                                        <x-dynamic-component :component="$cardComponent" :icon="$item['icon'] ?? null" :title="$item['title']"
                                            :text="$item['text'] ?? null" :url="$item['url'] ?? null"
                                            :link-label="$item['linkLabel'] ?? null"
                                            :tone="$item['tone'] ?? ($block['tone'] ?? 'gold')" />
                                    @endforeach
                                </div>
                            </div>
                        @elseif ($layout === 'rail')
                            <div class="flex snap-x gap-4 overflow-x-auto pb-2 [scrollbar-width:thin]">
                                @foreach ($items as $item)
                                    <div class="w-[280px] shrink-0 snap-start sm:w-[300px]">
                                        <x-dynamic-component :component="$cardComponent" :icon="$item['icon'] ?? null" :title="$item['title']"
                                            :text="$item['text'] ?? null" :url="$item['url'] ?? null"
                                            :link-label="$item['linkLabel'] ?? null"
                                            :tone="$item['tone'] ?? ($block['tone'] ?? 'gold')" />
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($layout === 'stack')
                            <div class="flex flex-col divide-y divide-[#E2E8F0] border-y border-[#E2E8F0] dark:divide-[#1E3A52] dark:border-[#1E3A52]">
                                @foreach ($items as $item)
                                    @php $tag = ! empty($item['url']) ? 'a' : 'div'; @endphp
                                    <{{ $tag }} @if (! empty($item['url'])) href="{{ $item['url'] }}" @endif
                                        class="group grid gap-3 py-5 transition-transform duration-200 hover:translate-x-1 sm:grid-cols-[auto_1fr_auto] sm:items-center">
                                        @if (! empty($item['icon']))
                                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FEF3C7] text-[#B45309] dark:bg-[rgba(255,186,64,0.18)] dark:text-[#FFBA40]">
                                                <x-portal.icon :name="$item['icon']" class="h-5 w-5" />
                                            </span>
                                        @endif
                                        <span>
                                            <span class="block text-[16px] font-semibold text-[#001E2E] dark:text-[#CEE5FF]">{{ $item['title'] }}</span>
                                            @if (! empty($item['text']))
                                                <span class="mt-1 block text-[13px] leading-5 text-[#475569] dark:text-[#C2C7CC]">{{ $item['text'] }}</span>
                                            @endif
                                        </span>
                                        @if (! empty($item['url']))
                                            <span class="inline-flex items-center gap-1 text-[13px] font-bold text-[#B45309] dark:text-[#FFBA40]">
                                                {{ $item['linkLabel'] ?? 'Buka' }}
                                                <x-portal.icon name="arrow-right" class="h-3.5 w-3.5" />
                                            </span>
                                        @endif
                                    </{{ $tag }}>
                                @endforeach
                            </div>
                        @else
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($items as $item)
                                    <x-dynamic-component :component="$cardComponent" :icon="$item['icon'] ?? null" :title="$item['title']"
                                        :text="$item['text'] ?? null" :url="$item['url'] ?? null"
                                        :link-label="$item['linkLabel'] ?? null"
                                        :tone="$item['tone'] ?? ($block['tone'] ?? 'gold')" />
                                @endforeach
                            </div>
                        @endif
                    @else
                        <x-portal.empty-state :message="$block['empty'] ?? null" />
                    @endif
                @endif

                @if ($type === 'channels')
                    @php $channels = $block['channels'] ?? ($block['items'] ?? []); @endphp
                    @if (count($channels) > 0)
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($channels as $channel)
                                <x-portal.channel-card :title="$channel['title']" :text="$channel['text'] ?? null"
                                    :url="$channel['url'] ?? null" :link-label="$channel['linkLabel'] ?? 'Hubungi'"
                                    :icon="$channel['icon'] ?? null" :priority="$channel['priority'] ?? null"
                                    :tone="$channel['tone'] ?? 'default'" />
                            @endforeach
                        </div>
                    @endif
                @endif

                @if ($type === 'media-list')
                    @php $media = $block['media'] ?? ($block['items'] ?? []); @endphp
                    @if (count($media) > 0)
                        <div class="flex flex-col gap-3">
                            @foreach ($media as $item)
                                <x-portal.media-item :title="$item['title']" :text="$item['text'] ?? null"
                                    :url="$item['url'] ?? null" :meta="$item['meta'] ?? null"
                                    :kind="$item['kind'] ?? ($block['kind'] ?? 'artikel')"
                                    :image="$item['image'] ?? null" />
                            @endforeach
                        </div>
                    @else
                        <x-portal.empty-state :message="$block['empty'] ?? null" />
                    @endif
                @endif

                @if ($type === 'gallery')
                    @php $gallery = $block['gallery'] ?? ($block['items'] ?? []); @endphp
                    @if (count($gallery) > 0)
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($gallery as $item)
                                <figure class="group overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#0B2233] dark:border-[#1E3A52]">
                                    <div class="relative aspect-[4/3] overflow-hidden">
                                        <img src="{{ $item['image'] ?? asset('assets/narkoba/kampus.png') }}"
                                            alt="{{ $item['title'] ?? '' }}"
                                            class="h-full w-full object-cover opacity-80 transition-transform duration-500 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(0,21,38,0)_40%,rgba(0,21,38,0.85)_100%)]"></div>
                                        @if (! empty($item['title']))
                                            <figcaption class="absolute inset-x-0 bottom-0 p-4 text-[14px] font-semibold text-white">
                                                {{ $item['title'] }}
                                                @if (! empty($item['text']))
                                                    <span class="mt-1 block text-[12px] font-normal text-[#C2C7CC]">{{ $item['text'] }}</span>
                                                @endif
                                            </figcaption>
                                        @endif
                                    </div>
                                </figure>
                            @endforeach
                        </div>
                    @else
                        <x-portal.empty-state :message="$block['empty'] ?? null" />
                    @endif
                @endif

                @if ($type === 'org-list')
                    @php $members = $block['members'] ?? ($block['items'] ?? []); @endphp
                    @if (count($members) > 0)
                        <div class="flex flex-col divide-y divide-[#E2E8F0] overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] dark:divide-[#1E3A52] dark:border-[#1E3A52]">
                            @foreach ($members as $member)
                                <div class="grid gap-2 px-5 py-4 sm:grid-cols-[1.1fr_1fr_1.2fr] sm:items-center">
                                    <div>
                                        <p class="text-[15px] font-semibold text-[#001E2E] dark:text-[#CEE5FF]">{{ $member['role'] ?? $member['title'] }}</p>
                                        @if (! empty($member['division']))
                                            <p class="text-[12px] uppercase tracking-[0.06em] text-[#94A3B8]">{{ $member['division'] }}</p>
                                        @endif
                                    </div>
                                    <p class="text-[14px] text-[#334155] dark:text-[#C2C7CC]">{{ $member['name'] ?? '—' }}</p>
                                    <p class="text-[13px] leading-5 text-[#475569] dark:text-[#C2C7CC]">{{ $member['text'] ?? $member['description'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-portal.empty-state title="Direktori belum dipublikasikan" :message="$block['empty'] ?? 'Data pejabat dan staf akan ditampilkan setelah dipublikasikan oleh pengelola biro.'" icon="users" />
                    @endif
                @endif

                @if ($type === 'steps')
                    <x-portal.steps :steps="$block['steps'] ?? []" :numbered="$block['numbered'] ?? true"
                        :layout="$block['layout'] ?? 'grid'" />
                @endif

                @if ($type === 'stats')
                    @php $stats = $block['stats'] ?? []; @endphp
                    @if (count($stats) > 0)
                        <div @class([
                            'grid gap-4',
                            'sm:grid-cols-2 lg:grid-cols-4' => ($block['layout'] ?? 'grid') !== 'dashboard',
                            'sm:grid-cols-2' => ($block['layout'] ?? 'grid') === 'dashboard',
                        ])>
                            @foreach ($stats as $stat)
                                <x-portal.statistic-card :value="$stat['value'] ?? null" :label="$stat['label']"
                                    :note="$stat['note'] ?? null" :icon="$stat['icon'] ?? null"
                                    :pending="$stat['pending'] ?? false"
                                    :emphasis="($block['layout'] ?? null) === 'dashboard'" />
                            @endforeach
                        </div>
                    @else
                        <x-portal.empty-state :message="$block['empty'] ?? null" />
                    @endif
                @endif

                @if ($type === 'team')
                    @php $members = $block['members'] ?? []; @endphp
                    @if (count($members) > 0)
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($members as $member)
                                <x-portal.team-card :role="$member['role']" :name="$member['name'] ?? null"
                                    :description="$member['text'] ?? null" :division="$member['division'] ?? null"
                                    :image="$member['image'] ?? null" />
                            @endforeach
                        </div>
                    @else
                        <x-portal.empty-state title="Direktori belum dipublikasikan" :message="$block['empty'] ?? 'Data pejabat dan staf akan ditampilkan setelah dipublikasikan oleh pengelola biro.'" icon="users" />
                    @endif
                @endif

                @if ($type === 'timeline')
                    <x-portal.timeline :items="$block['items'] ?? []" />
                @endif

                @if ($type === 'documents')
                    @php
                        $documents = $block['documents'] ?? [];
                        $categories = collect($documents)->pluck('category')->filter()->unique()->values()->all();
                        $filterOptions = collect($categories)->map(fn ($c) => ['value' => $c, 'label' => $c])->all();
                        $currentCategory = request('kategori');
                        $search = request('cari');
                        if ($currentCategory && $currentCategory !== 'semua') {
                            $documents = array_values(array_filter($documents, fn ($d) => ($d['category'] ?? null) === $currentCategory));
                        }
                        if ($search) {
                            $documents = array_values(array_filter($documents, function ($d) use ($search) {
                                return str_contains(mb_strtolower(($d['title'] ?? '') . ' ' . ($d['number'] ?? '')), mb_strtolower($search));
                            }));
                        }
                    @endphp

                    @if (($block['filter'] ?? false) && count($filterOptions) > 0)
                        <div class="mb-6">
                            <x-portal.filter-bar :options="$filterOptions" :current="$currentCategory"
                                :base-url="url()->current()" />
                        </div>
                    @endif

                    @if (count($documents) > 0)
                        <div class="flex flex-col gap-3">
                            @foreach ($documents as $document)
                                <x-portal.document-card :title="$document['title']" :number="$document['number'] ?? null"
                                    :date="$document['date'] ?? null" :category="$document['category'] ?? null"
                                    :status="$document['status'] ?? null" :url="$document['url'] ?? null"
                                    :format="$document['format'] ?? 'PDF'"
                                    :description="$document['description'] ?? null"
                                    :size="$document['size'] ?? null" />
                            @endforeach
                        </div>
                    @else
                        <x-portal.empty-state :message="$block['empty'] ?? null" icon="shield-check" />
                    @endif
                @endif

                @if ($type === 'faq')
                    <x-portal.faq-item :items="$block['faq'] ?? []" :open-first="$block['openFirst'] ?? true"
                        :searchable="$block['search'] ?? false" :id-prefix="'faq-' . $loop->index" />
                @endif

                @if ($type === 'news')
                    @php $articles = \App\Content\Articles::all(); @endphp
                    @if (count($articles) > 0)
                        <div class="grid auto-rows-fr gap-4 md:grid-cols-2">
                            @foreach ($articles as $article)
                                <x-portal.article-card :title="$article['title']" :excerpt="$article['excerpt'] ?? null"
                                    :category="$article['category'] ?? null" :date="$article['date'] ?? null"
                                    :url="route('informasi.berita.show', $article['slug'])" />
                            @endforeach
                        </div>
                    @else
                        <x-portal.empty-state title="Belum ada berita" message="Berita resmi akan ditampilkan setelah diterbitkan oleh biro." icon="news" />
                    @endif
                @endif

                @if ($type === 'alert')
                    <x-portal.alert-box :title="$block['title'] ?? null" :tone="$block['alertTone'] ?? 'info'"
                        :icon="$block['icon'] ?? null">
                        @foreach (($block['paragraphs'] ?? [$block['text'] ?? '']) as $paragraph)
                            <p class="mb-2 last:mb-0">{{ $paragraph }}</p>
                        @endforeach
                        @if (! empty($block['linkLabel']) && ! empty($block['linkUrl']))
                            <a href="{{ $block['linkUrl'] }}" class="mt-2 inline-block font-bold underline">{{ $block['linkLabel'] }}</a>
                        @endif
                    </x-portal.alert-box>
                @endif

                @if ($type === 'split')
                    <div class="grid gap-8 lg:grid-cols-2 lg:items-start">
                        <div class="order-2 lg:order-1">
                            @foreach (($block['paragraphs'] ?? []) as $paragraph)
                                <p class="mb-4 text-[15px] leading-7 text-[#334155] last:mb-0 dark:text-[#C2C7CC]">{{ $paragraph }}</p>
                            @endforeach

                            @if (! empty($block['bullets']))
                                <ul class="mt-5 flex flex-col gap-2.5">
                                    @foreach ($block['bullets'] as $bullet)
                                        <li class="flex items-start gap-2.5 text-[14px] leading-[22px] text-[#334155] dark:text-[#C2C7CC]">
                                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#FFB630] dark:bg-[#FFBA40]" aria-hidden="true"></span>
                                            <span>{{ $bullet }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="order-1 flex flex-col gap-4 lg:order-2">
                            @foreach (($block['items'] ?? []) as $item)
                                <div class="rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] p-5 dark:border-[#1E3A52]">
                                    <h3 class="text-[15px] font-semibold leading-[22px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $item['title'] }}</h3>
                                    @if (! empty($item['text']))
                                        <p class="mt-2 text-[13px] leading-[21px] text-[#475569] dark:text-[#C2C7CC]">{{ $item['text'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($type === 'table')
                    @php $columns = $block['columns'] ?? []; $rows = $block['rows'] ?? []; @endphp
                    @if (count($rows) > 0)
                        <div class="flex flex-col gap-3 md:hidden">
                            @foreach ($rows as $row)
                                <div class="rounded-2xl border border-[#E2E8F0] bg-white dark:bg-[rgba(6,33,53,0.7)] p-5 dark:border-[#1E3A52]">
                                    @if (! empty($row['_title']))
                                        <p class="mb-3 text-[15px] font-semibold leading-[22px] text-[#001E2E] dark:text-[#CEE5FF]">{{ $row['_title'] }}</p>
                                    @endif
                                    <dl class="flex flex-col gap-2">
                                        @foreach ($columns as $column)
                                            @if (! empty($row[$column['key']]))
                                                <div class="flex justify-between gap-4 text-[13px]">
                                                    <dt class="shrink-0 text-[#64748B] dark:text-[#94A3B8]">{{ $column['label'] }}</dt>
                                                    <dd class="text-right font-medium text-[#334155] dark:text-[#C2C7CC]">{{ $row[$column['key']] }}</dd>
                                                </div>
                                            @endif
                                        @endforeach
                                    </dl>
                                </div>
                            @endforeach
                        </div>

                        <div class="hidden overflow-hidden rounded-2xl border border-[#E2E8F0] md:block dark:border-[#1E3A52]">
                            <table class="w-full border-collapse text-left">
                                <caption class="sr-only">{{ $block['caption'] ?? ($block['heading'] ?? 'Tabel data') }}</caption>
                                <thead>
                                    <tr class="bg-[#F1F5F9] dark:bg-[#0B2233]">
                                        @foreach ($columns as $column)
                                            <th scope="col"
                                                class="px-5 py-3 text-[12px] font-bold uppercase tracking-[0.06em] text-[#475569] dark:text-[#C2C7CC]">{{ $column['label'] }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F1F5F9] dark:divide-[#1E3A52]">
                                    @foreach ($rows as $row)
                                        <tr class="bg-white dark:bg-[rgba(6,33,53,0.7)]">
                                            @foreach ($columns as $column)
                                                <td class="px-5 py-4 text-[14px] leading-[21px] text-[#334155] dark:text-[#C2C7CC]">
                                                    {{ $row[$column['key']] ?? '-' }}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <x-portal.empty-state :message="$block['empty'] ?? null" icon="shield-check" />
                    @endif
                @endif

                @if ($type === 'empty')
                    <x-portal.empty-state :title="$block['title'] ?? null" :message="$block['empty'] ?? null"
                        :icon="$block['icon'] ?? null" />
                @endif

            @if (($block['heading'] ?? null) || ($block['intro'] ?? null))
                </div>
            @endif

            @if (! empty($block['linkLabel']) && ! empty($block['linkUrl']))
                <a href="{{ $block['linkUrl'] }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#132C40] px-6 py-3 text-[13px] font-bold uppercase tracking-[0.05em] text-[#FFBA40] transition-colors hover:bg-[#0B2233] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFBA40] dark:bg-[#132C40]">
                    {{ $block['linkLabel'] }}
                </a>
            @endif
        </div>
    </section>
@endforeach
