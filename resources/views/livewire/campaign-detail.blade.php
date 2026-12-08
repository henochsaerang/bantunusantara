@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
@endpush

@php
    $isPreview = ! in_array($campaign->status, ['approved', 'urgent', 'closed'], true);
    $isClosed = $campaign->is_expired || $campaign->status === 'closed';
    $progress = $campaign->progress_percentage;
    $approvedPending = (float) $disbursements->where('status', 'approved')->sum('amount');
    $latestNeeds = $latestReport
        ? collect(explode(',', (string) $latestReport->urgent_needs))->map(fn ($need) => trim($need))->filter()->take(4)
        : collect();
@endphp

<div>
    {{-- Breadcrumb --}}
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-1.5 text-[11px] text-slate-400" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-emerald-700">Beranda</a>
                <span>/</span>
                <a href="{{ route('home') }}#kampanye" class="transition hover:text-emerald-700">Kampanye</a>
                <span>/</span>
                <span class="max-w-[220px] truncate font-medium text-slate-600">{{ $campaign->title }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2">
                <span class="bn-badge {{ $campaign->status_badge_class }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ $campaign->status_label }}
                </span>
                @if ($isOwner)
                    <a href="{{ route('volunteer.dashboard') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[10px] font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                        <x-icon name="chart" class="h-3 w-3" /> Kelola kampanye
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if ($isPreview)
            <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[11px] leading-relaxed text-amber-900">
                <x-icon name="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0" />
                <p>
                    <strong class="font-semibold">Pratinjau terbatas.</strong>
                    Kampanye ini berstatus <span class="font-semibold">{{ $campaign->status_label }}</span> dan hanya terlihat oleh pemilik serta moderator.
                    Donasi baru dapat dibuka setelah verifikasi legalitas organisasi dan persetujuan admin.
                </p>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- =====================================================
                 LEFT COLUMN
            ====================================================== --}}
            <div class="min-w-0 space-y-6 lg:col-span-8">
                {{-- Header --}}
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] font-bold text-slate-600 shadow-sm">
                            <x-icon :name="config('bantunusantara.categories.'.$campaign->category.'.icon', 'heart')" class="h-3.5 w-3.5 text-emerald-600" />
                            {{ $campaign->category_label }}
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-rose-700">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-600"></span>
                            </span>
                            LIVE TRACKER TERVERIFIKASI
                        </span>
                        @if ($campaign->is_urgent && ! $isClosed)
                            <span class="bn-badge border-rose-200 bg-rose-600 text-white">Butuh bantuan mendesak</span>
                        @endif
                    </div>

                    <h1 class="mt-3 max-w-3xl font-display text-2xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-[2rem]">
                        {{ $campaign->title }}
                    </h1>

                    <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-[11px] text-slate-500">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="map-pin" class="h-3.5 w-3.5 text-slate-400" /> {{ $campaign->location_name }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="calendar" class="h-3.5 w-3.5 text-slate-400" /> Berakhir {{ tanggal($campaign->expired_at) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="clock" class="h-3.5 w-3.5 text-slate-400" /> Diperbarui {{ waktu_relatif($campaign->updated_at) }}
                        </span>
                    </div>
                </div>

                {{-- Cover --}}
                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm">
                    @if ($campaign->cover_url)
                        <img src="{{ $campaign->cover_url }}" alt="Dokumentasi lapangan {{ $campaign->title }}"
                             class="aspect-[16/9] w-full object-cover {{ $isClosed ? 'grayscale' : '' }}">
                    @else
                        <div class="flex aspect-[16/9] w-full items-center justify-center bg-gradient-to-br from-slate-800 to-emerald-950">
                            <x-icon :name="config('bantunusantara.categories.'.$campaign->category.'.icon', 'heart')" class="h-20 w-20 text-white/20" />
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 flex flex-wrap items-end justify-between gap-3 p-4 sm:p-5">
                        <div class="flex items-center gap-2 rounded-xl border border-white/15 bg-slate-950/50 px-3 py-2 backdrop-blur-md">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-rose-500"></span>
                            </span>
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-white">Live dari lapangan</p>
                        </div>
                        @if ($isClosed)
                            <span class="rounded-full bg-white/90 px-3 py-1.5 text-[10px] font-bold text-slate-800">Arsip · Donasi ditutup</span>
                        @endif
                    </div>
                </div>

                {{-- Organizer verification --}}
                <div class="bn-card flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-700">
                            <x-icon name="building" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="flex flex-wrap items-center gap-1.5 text-[12px] font-bold text-slate-900">
                                {{ $campaign->user?->organization_name ?: 'Relawan Terverifikasi' }}
                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-700">
                                    <x-icon name="shield-check" class="h-2.5 w-2.5" /> Legal terverifikasi
                                </span>
                            </p>
                            <p class="mt-0.5 text-[10px] text-slate-500">
                                Izin PUB: <span class="font-mono text-slate-600">{{ $campaign->user?->legal_permit_number ?: '—' }}</span>
                            </p>
                            <p class="mt-0.5 text-[10px] text-slate-400">
                                PIC {{ $campaign->user?->name }} · diverifikasi admin {{ $campaign->verified_at ? tanggal($campaign->verified_at) : '—' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-[9px] font-semibold text-slate-500">
                        <x-icon name="lock" class="h-3 w-3 text-emerald-600" /> Permensos 8/2021
                    </div>
                </div>

                {{-- Live Impact Scorecard --}}
                <div class="bn-card overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3.5">
                        <div class="flex items-center gap-2.5">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-600"></span>
                            </span>
                            <h2 class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-700">Live Impact Scorecard</h2>
                        </div>
                        <p class="text-[10px] text-slate-400">
                            Agregat terverifikasi
                            @if ($latestReport?->verified_at)
                                · <span class="font-medium tabular-nums">{{ tanggal($latestReport->verified_at) }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="grid grid-cols-3 divide-x divide-slate-100">
                        <div class="p-4 sm:p-5">
                            <div class="flex items-center gap-1.5 text-rose-600">
                                <x-icon name="alert-triangle" class="h-4 w-4" />
                                <p class="text-[9px] font-bold uppercase tracking-wide">Korban Jiwa</p>
                            </div>
                            <p class="mt-2 font-display text-2xl font-extrabold tabular-nums text-slate-900 sm:text-[28px]">{{ angka($impact['fatalities']) }}</p>
                            <p class="mt-0.5 text-[9px] text-slate-400">jiwa</p>
                        </div>
                        <div class="p-4 sm:p-5">
                            <div class="flex items-center gap-1.5 text-amber-600">
                                <x-icon name="medical" class="h-4 w-4" />
                                <p class="text-[9px] font-bold uppercase tracking-wide">Luka-Luka</p>
                            </div>
                            <p class="mt-2 font-display text-2xl font-extrabold tabular-nums text-slate-900 sm:text-[28px]">{{ angka($impact['injured']) }}</p>
                            <p class="mt-0.5 text-[9px] text-slate-400">orang</p>
                        </div>
                        <div class="p-4 sm:p-5">
                            <div class="flex items-center gap-1.5 text-sky-700">
                                <x-icon name="users" class="h-4 w-4" />
                                <p class="text-[9px] font-bold uppercase tracking-wide">Pengungsi</p>
                            </div>
                            <p class="mt-2 font-display text-2xl font-extrabold tabular-nums text-slate-900 sm:text-[28px]">{{ angka($impact['displaced']) }}</p>
                            <p class="mt-0.5 text-[9px] text-slate-400">orang</p>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-3.5">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Kebutuhan mendesak:</span>
                                @forelse ($latestNeeds as $need)
                                    <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[9px] font-semibold text-amber-800">{{ $need }}</span>
                                @empty
                                    <span class="text-[9px] text-slate-400">Belum ada laporan terverifikasi.</span>
                                @endforelse
                            </div>
                            <span class="shrink-0 text-[9px] text-slate-400">
                                {{ $impact['reports_count'] }} laporan · {{ $impact['post_count'] }} posko
                            </span>
                        </div>
                        <p class="mt-2 flex items-center gap-1 text-[9px] text-slate-400">
                            <x-icon name="lock" class="h-2.5 w-2.5" />
                            Hanya angka agregat. Tidak ada nama, NIK, atau alamat korban yang disimpan.
                        </p>
                    </div>
                </div>

                {{-- Tabs --}}
                <div>
                    <div class="bn-scrollbar flex gap-1 overflow-x-auto rounded-xl border border-slate-200 bg-slate-100/80 p-1.5">
                        @foreach ([
                            'story' => ['label' => 'Live Story', 'icon' => 'megaphone', 'count' => $updates->count()],
                            'map' => ['label' => 'Lokasi & Peta', 'icon' => 'map-pin', 'count' => null],
                            'transparency' => ['label' => 'Transparansi Dana', 'icon' => 'chart', 'count' => $disbursements->count()],
                            'donors' => ['label' => 'Donatur & Doa', 'icon' => 'users', 'count' => $campaign->paid_donations_count],
                        ] as $key => $tabMeta)
                            <button type="button" wire:click="setTab('{{ $key }}')"
                                    @class([
                                        'bn-tab shrink-0',
                                        'bn-tab-active' => $tab === $key,
                                    ])>
                                <x-icon :name="$tabMeta['icon']" class="h-4 w-4" />
                                {{ $tabMeta['label'] }}
                                @if ($tabMeta['count'] !== null)
                                    <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold tabular-nums text-slate-500">{{ $tabMeta['count'] }}</span>
                                @endif
                                @if ($key === 'story' && $hasNewStories)
                                    <span class="relative flex h-1.5 w-1.5">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400"></span>
                                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-5">
                        {{-- ========== TAB: LIVE STORY ========== --}}
                        @if ($tab === 'story')
                            <div>
                                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h2 class="font-display text-lg font-extrabold text-slate-900">Kronologi lapangan</h2>
                                        <p class="mt-0.5 text-[11px] text-slate-500">Disusun oleh relawan terverifikasi dengan sumber konfirmasi resmi.</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] font-semibold text-slate-500">
                                        <x-icon name="refresh" class="h-3 w-3" /> Auto-update via Reverb
                                    </span>
                                </div>

                                @if ($updates->isEmpty())
                                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                                        <x-icon name="megaphone" class="mx-auto h-8 w-8 text-slate-300" />
                                        <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada kronologi lapangan</p>
                                        <p class="mt-1 text-[11px] text-slate-400">Pembaruan akan muncul di sini secara real-time.</p>
                                    </div>
                                @else
                                    <div class="relative">
                                        <div class="absolute bottom-0 left-[7px] top-2 w-0.5 bg-slate-200"></div>
                                        <div class="space-y-6">
                                            @foreach ($updates as $update)
                                                <article class="relative pl-8" wire:key="update-{{ $update->id }}">
                                                    <span @class([
                                                        'absolute left-0 top-1.5 flex h-4 w-4 items-center justify-center rounded-full border-4 border-white shadow',
                                                        'bg-rose-500' => $update->is_sensitive,
                                                        'bg-emerald-500' => ! $update->is_sensitive,
                                                    ])></span>

                                                    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                                                        <div class="p-5">
                                                            <div class="flex flex-wrap items-center gap-2">
                                                                <span class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-slate-500">
                                                                    Kronologi lapangan
                                                                </span>
                                                                @if ($update->is_sensitive)
                                                                    <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[9px] font-bold text-amber-800">
                                                                        <x-icon name="eye-off" class="h-2.5 w-2.5" /> Foto sensitif
                                                                    </span>
                                                                @endif
                                                                <span class="ml-auto inline-flex items-center gap-1 text-[10px] tabular-nums text-slate-400">
                                                                    <x-icon name="clock" class="h-3 w-3" />
                                                                    {{ tanggal_waktu($update->incident_time) }}
                                                                </span>
                                                            </div>

                                                            <h3 class="mt-2.5 font-display text-base font-bold leading-snug text-slate-900">{{ $update->title }}</h3>

                                                            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[10px] text-slate-500">
                                                                <span class="inline-flex items-center gap-1">
                                                                    <x-icon name="map-pin" class="h-3 w-3 text-slate-400" /> {{ $update->post_location }}
                                                                </span>
                                                                <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                                                                    <x-icon name="shield-check" class="h-3 w-3" /> {{ $update->source_verification }}
                                                                </span>
                                                            </div>

                                                            <div class="mt-3 space-y-3 text-[13px] leading-relaxed text-slate-600">
                                                                {!! nl2br(e($update->content)) !!}
                                                            </div>

                                                            @if ($update->getMedia('story_photos')->isNotEmpty())
                                                                <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
                                                                    @foreach ($update->getMedia('story_photos') as $photo)
                                                                        <x-sensitive-image :url="$photo->getUrl()"
                                                                                           :alt="'Dokumentasi: '.$update->title"
                                                                                           :sensitive="$update->is_sensitive" />
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-3">
                                                            <span class="inline-flex items-center gap-1.5 text-[10px] text-slate-500">
                                                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-slate-900 text-[8px] font-bold text-white">{{ $update->user?->initials }}</span>
                                                                {{ $update->user?->name }} · {{ $update->user?->organization_label }}
                                                            </span>
                                                            <span class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">
                                                                Sumber terverifikasi
                                                            </span>
                                                        </div>
                                                    </div>
                                                </article>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- ========== TAB: MAP ========== --}}
                        @if ($tab === 'map')
                            <div class="space-y-5">
                                <div class="bn-card p-5">
                                    <h2 class="font-display text-lg font-extrabold text-slate-900">Lokasi &amp; peta posko</h2>
                                    <p class="mt-1 text-[11px] text-slate-500">Titik koordinat posko utama kampanye. Peta dimuat melalui Leaflet.js dan OpenStreetMap.</p>

                                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Lokasi</p>
                                            <p class="mt-1 text-xs font-semibold leading-snug text-slate-800">{{ $campaign->location_name }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Koordinat</p>
                                            <p class="mt-1 font-mono text-xs font-semibold tabular-nums text-slate-800">{{ number_format((float) $campaign->latitude, 5, ',', '.') }}, {{ number_format((float) $campaign->longitude, 5, ',', '.') }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Posko terdata</p>
                                            <p class="mt-1 text-xs font-semibold tabular-nums text-slate-800">{{ $impact['post_count'] }} titik</p>
                                        </div>
                                    </div>

                                    <div wire:ignore class="mt-4 overflow-hidden rounded-2xl border border-slate-200"
                                         x-data
                                         x-init="window.bnMapInit($refs.map, '{{ $campaign->latitude }}', '{{ $campaign->longitude }}', @js($campaign->location_name))">
                                        <div x-ref="map" class="h-[420px] w-full"></div>
                                    </div>
                                </div>

                                <div class="bn-card p-5">
                                    <h3 class="font-display text-base font-bold text-slate-900">Deskripsi kampanye</h3>
                                    <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                                        {!! nl2br(e($campaign->description)) !!}
                                    </div>
                                </div>

                                <div class="bn-card p-5">
                                    <h3 class="font-display text-base font-bold text-slate-900">Posko &amp; sumber data terverifikasi</h3>
                                    <div class="mt-3 space-y-2">
                                        @forelse ($verifiedReports as $report)
                                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-2.5">
                                                <div>
                                                    <p class="text-[11px] font-semibold text-slate-800">{{ $report->post_name }}</p>
                                                    <p class="text-[9px] text-slate-400">Sumber: {{ $report->reference_source }}</p>
                                                </div>
                                                <div class="flex items-center gap-3 text-[10px] tabular-nums text-slate-500">
                                                    <span class="text-rose-600">{{ angka($report->fatalities_count) }} jiwa</span>
                                                    <span class="text-amber-600">{{ angka($report->injured_count) }} luka</span>
                                                    <span class="text-sky-700">{{ angka($report->displaced_count) }} mengungsi</span>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-[11px] text-slate-400">Belum ada posko terverifikasi.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- ========== TAB: TRANSPARENCY ========== --}}
                        @if ($tab === 'transparency')
                            <div class="space-y-5">
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <div class="bn-card p-4">
                                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Dana terkumpul</p>
                                        <p class="mt-1.5 font-display text-lg font-extrabold tabular-nums text-slate-900">{{ rupiah($campaign->collected_amount) }}</p>
                                        <p class="mt-0.5 text-[9px] text-slate-400">Dari donasi berstatus paid</p>
                                    </div>
                                    <div class="bn-card p-4">
                                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Sudah disalurkan</p>
                                        <p class="mt-1.5 font-display text-lg font-extrabold tabular-nums text-emerald-700">{{ rupiah($totalDisbursed) }}</p>
                                        <p class="mt-0.5 text-[9px] text-slate-400">Disertai nota &amp; foto</p>
                                    </div>
                                    <div class="bn-card p-4">
                                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Saldo tersedia</p>
                                        <p class="mt-1.5 font-display text-lg font-extrabold tabular-nums text-slate-900">{{ rupiah($availableBalance) }}</p>
                                        <p class="mt-0.5 text-[9px] text-slate-400">Dana disetujui menunggu: {{ rupiah($approvedPending) }}</p>
                                    </div>
                                </div>

                                <div class="bn-card overflow-hidden">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3.5">
                                        <div>
                                            <h2 class="font-display text-base font-bold text-slate-900">Riwayat pencairan dana</h2>
                                            <p class="text-[10px] text-slate-400">Setiap pencairan melewati persetujuan moderator dan wajib ber-bukti.</p>
                                        </div>
                                        <span class="bn-badge border-emerald-200 bg-emerald-50 text-emerald-700">
                                            <x-icon name="shield-check" class="h-3 w-3" /> Audit-ready
                                        </span>
                                    </div>

                                    <div class="divide-y divide-slate-100">
                                        @forelse ($disbursements as $disbursement)
                                            <div class="p-5" wire:key="disbursement-{{ $disbursement->id }}">
                                                <div class="flex flex-wrap items-start justify-between gap-3">
                                                    <div class="flex items-start gap-3">
                                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-500">
                                                            <x-icon name="truck" class="h-4 w-4" />
                                                        </span>
                                                        <div>
                                                            <p class="text-[13px] font-bold text-slate-900">{{ $disbursement->purpose }}</p>
                                                            <p class="mt-0.5 text-[10px] text-slate-400">
                                                                Diajukan {{ tanggal($disbursement->created_at) }}
                                                                @if ($disbursement->disbursed_at) · Disalurkan {{ tanggal($disbursement->disbursed_at) }} @endif
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="font-display text-sm font-extrabold tabular-nums text-slate-900">{{ rupiah($disbursement->amount) }}</p>
                                                        <span class="bn-badge mt-1 {{ $disbursement->status_badge_class }}">{{ $disbursement->status_label }}</span>
                                                    </div>
                                                </div>

                                                <p class="mt-2.5 text-[11px] leading-relaxed text-slate-500">{{ $disbursement->description }}</p>

                                                @if ($disbursement->rejection_reason)
                                                    <p class="mt-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[10px] text-rose-800">
                                                        <strong class="font-semibold">Catatan moderator:</strong> {{ $disbursement->rejection_reason }}
                                                    </p>
                                                @endif

                                                @if ($disbursement->getMedia('disbursement_proofs')->isNotEmpty())
                                                    <div class="mt-3">
                                                        <p class="mb-1.5 flex items-center gap-1 text-[9px] font-bold uppercase tracking-wide text-slate-400">
                                                            <x-icon name="document" class="h-3 w-3" /> Bukti penyaluran
                                                        </p>
                                                        <div class="flex flex-wrap gap-2">
                                                            @foreach ($disbursement->getMedia('disbursement_proofs') as $proof)
                                                                <a href="{{ $proof->getUrl() }}" target="_blank" rel="noopener"
                                                                   class="group relative block h-16 w-20 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
                                                                    <img src="{{ $proof->getUrl() }}" alt="Bukti penyaluran {{ $disbursement->purpose }}"
                                                                         loading="lazy" class="h-full w-full object-cover transition group-hover:scale-105">
                                                                    <span class="absolute inset-0 flex items-center justify-center bg-slate-950/0 opacity-0 transition group-hover:bg-slate-950/40 group-hover:opacity-100">
                                                                        <x-icon name="external" class="h-4 w-4 text-white" />
                                                                    </span>
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @empty
                                            <div class="px-5 py-10 text-center">
                                                <x-icon name="wallet" class="mx-auto h-7 w-7 text-slate-300" />
                                                <p class="mt-2 text-xs font-semibold text-slate-500">Belum ada pencairan dana</p>
                                                <p class="mt-0.5 text-[10px] text-slate-400">Dana akan tetap tersimpan dan hanya dicairkan dengan bukti.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="flex items-start gap-2.5 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-[10px] leading-relaxed text-sky-900">
                                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
                                    <p>
                                        Pencairan hanya dapat diajukan maksimal sebesar saldo tersedia dan wajib melampirkan nota/bukti.
                                        Admin memverifikasi bukti sebelum status berubah menjadi <strong class="font-semibold">Sudah Disalurkan</strong>.
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- ========== TAB: DONORS ========== --}}
                        @if ($tab === 'donors')
                            <div class="space-y-5">
                                <div class="bn-card p-5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <h2 class="font-display text-lg font-extrabold text-slate-900">Donatur &amp; doa</h2>
                                            <p class="mt-0.5 text-[11px] text-slate-500">Nama anonim ditampilkan sebagai “Hamba Allah”. Nomor telepon tidak pernah ditampilkan.</p>
                                        </div>
                                        <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-semibold tabular-nums text-slate-600">
                                            {{ angka($campaign->paid_donations_count) }} donatur
                                        </span>
                                    </div>
                                </div>

                                <div class="space-y-2.5">
                                    @forelse ($donations as $donation)
                                        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm" wire:key="donation-{{ $donation->id }}">
                                            <div class="flex items-start gap-3">
                                                <span @class([
                                                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-[10px] font-bold',
                                                    'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' => ! $donation->is_anonymous,
                                                    'bg-slate-100 text-slate-500 ring-1 ring-slate-200' => $donation->is_anonymous,
                                                ])>
                                                    {{ $donation->initials }}
                                                </span>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <p class="text-[12px] font-bold text-slate-900">{{ $donation->display_name }}</p>
                                                            @if ($donation->is_anonymous)
                                                                <span class="rounded-full border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[8px] font-semibold uppercase tracking-wide text-slate-500">Anonim</span>
                                                            @endif
                                                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-1.5 py-0.5 text-[8px] font-semibold text-emerald-700">Terverifikasi</span>
                                                        </div>
                                                        <p class="font-display text-xs font-extrabold tabular-nums text-slate-900">{{ rupiah($donation->amount) }}</p>
                                                    </div>
                                                    @if ($donation->message)
                                                        <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500">“{{ $donation->message }}”</p>
                                                    @endif
                                                    <div class="mt-1.5 flex flex-wrap items-center gap-2 text-[9px] text-slate-400">
                                                        <span>{{ waktu_relatif($donation->created_at) }}</span>
                                                        <span>·</span>
                                                        <span>{{ $donation->payment_method_label }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                                            <x-icon name="heart" class="mx-auto h-8 w-8 text-slate-300" />
                                            <p class="mt-2 text-xs font-semibold text-slate-500">Belum ada donasi</p>
                                            <p class="mt-0.5 text-[10px] text-slate-400">Jadilah yang pertama mendukung kampanye ini.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- =====================================================
                 RIGHT COLUMN — STICKY DONATION WIDGET
            ====================================================== --}}
            <aside class="min-w-0 lg:col-span-4">
                <div class="sticky top-24 space-y-4">
                    <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white/95 p-6 shadow-lg backdrop-blur-md">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Dana terkumpul</p>
                            <span class="bn-badge border-emerald-200 bg-emerald-50 text-emerald-700">
                                <x-icon name="shield-check" class="h-3 w-3" /> Terverifikasi
                            </span>
                        </div>

                        <p class="mt-2 font-display text-[28px] font-extrabold leading-none tracking-tight tabular-nums text-slate-900">
                            {{ rupiah($campaign->collected_amount) }}
                        </p>
                        <p class="mt-1.5 text-[11px] text-slate-500">
                            dari target <span class="font-semibold tabular-nums text-slate-700">{{ rupiah($campaign->target_amount) }}</span>
                        </p>

                        <div class="mt-4">
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="bn-progress h-full rounded-full {{ $campaign->is_urgent ? 'bg-gradient-to-r from-rose-500 to-rose-600' : 'bg-gradient-to-r from-emerald-500 to-emerald-600' }}"
                                     style="width: {{ max(2, $progress) }}%"></div>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between text-[10px]">
                                <span class="font-bold tabular-nums {{ $campaign->is_urgent ? 'text-rose-600' : 'text-emerald-700' }}">{{ persen($progress) }} tercapai</span>
                                <span class="tabular-nums text-slate-400">{{ angka($campaign->paid_donations_count) }} donatur</span>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 divide-x divide-slate-100 rounded-xl border border-slate-100 bg-slate-50/70 py-2.5">
                            <div class="px-3 text-center">
                                <p class="font-display text-sm font-extrabold tabular-nums text-slate-900">{{ angka($campaign->days_remaining) }}</p>
                                <p class="text-[9px] uppercase tracking-wide text-slate-400">Hari tersisa</p>
                            </div>
                            <div class="px-3 text-center">
                                <p class="font-display text-sm font-extrabold tabular-nums text-slate-900">{{ angka($impact['displaced']) }}</p>
                                <p class="text-[9px] uppercase tracking-wide text-slate-400">Pengungsi terdata</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            @if ($campaign->is_donation_open)
                                <button type="button" wire:click="openDonation" class="bn-btn-rose w-full py-3.5 text-sm shadow-md shadow-rose-600/10">
                                    <x-icon name="heart" class="h-4 w-4" /> Donasi Sekarang
                                </button>
                                <p class="mt-2 text-center text-[9px] text-slate-400">Transaksi instan tersimulasi · QRIS / VA BCA / VA Mandiri</p>
                            @else
                                <button type="button" disabled class="bn-btn w-full cursor-not-allowed bg-slate-100 py-3.5 text-sm text-slate-500 ring-1 ring-slate-200">
                                    <x-icon name="lock" class="h-4 w-4" /> Donasi Ditutup
                                </button>
                                <p class="mt-2 text-center text-[10px] font-medium text-slate-500">{{ $campaign->donation_closed_reason }}</p>
                            @endif
                        </div>

                        @if (! $isClosed)
                            <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50/60 p-3"
                                 x-data="window.bnCountdown(@js($campaign->expired_at?->toIso8601String()))">
                                <p class="text-center text-[9px] font-bold uppercase tracking-[0.12em] text-slate-400">Masa aktif berakhir dalam</p>
                                <div class="mt-2 grid grid-cols-4 gap-1.5 text-center">
                                    <div class="rounded-lg bg-white py-1.5 shadow-sm ring-1 ring-slate-100">
                                        <p class="font-display text-sm font-extrabold tabular-nums text-slate-900" x-text="String(days).padStart(2, '0')">{{ str_pad((string) $campaign->days_remaining, 2, '0', STR_PAD_LEFT) }}</p>
                                        <p class="text-[8px] uppercase tracking-wide text-slate-400">Hari</p>
                                    </div>
                                    <div class="rounded-lg bg-white py-1.5 shadow-sm ring-1 ring-slate-100">
                                        <p class="font-display text-sm font-extrabold tabular-nums text-slate-900" x-text="String(hours).padStart(2, '0')">00</p>
                                        <p class="text-[8px] uppercase tracking-wide text-slate-400">Jam</p>
                                    </div>
                                    <div class="rounded-lg bg-white py-1.5 shadow-sm ring-1 ring-slate-100">
                                        <p class="font-display text-sm font-extrabold tabular-nums text-slate-900" x-text="String(minutes).padStart(2, '0')">00</p>
                                        <p class="text-[8px] uppercase tracking-wide text-slate-400">Menit</p>
                                    </div>
                                    <div class="rounded-lg bg-white py-1.5 shadow-sm ring-1 ring-slate-100">
                                        <p class="font-display text-sm font-extrabold tabular-nums text-slate-900" x-text="String(seconds).padStart(2, '0')">00</p>
                                        <p class="text-[8px] uppercase tracking-wide text-slate-400">Detik</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-4 space-y-2 border-t border-slate-100 pt-4">
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="inline-flex items-center gap-1.5 text-slate-500"><x-icon name="banknote" class="h-3.5 w-3.5 text-slate-400" /> Dana disalurkan</span>
                                <span class="font-semibold tabular-nums text-slate-800">{{ rupiah($totalDisbursed) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="inline-flex items-center gap-1.5 text-slate-500"><x-icon name="wallet" class="h-3.5 w-3.5 text-slate-400" /> Saldo tersedia</span>
                                <span class="font-semibold tabular-nums text-slate-800">{{ rupiah($availableBalance) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="inline-flex items-center gap-1.5 text-slate-500"><x-icon name="lock" class="h-3.5 w-3.5 text-slate-400" /> Batas anonim</span>
                                <span class="font-semibold tabular-nums text-slate-800">{{ rupiah((float) config('bantunusantara.anonymous_limit')) }}</span>
                            </div>
                        </div>

                        <p class="mt-3 flex items-start gap-1.5 text-[9px] leading-relaxed text-slate-400">
                            <x-icon name="info" class="mt-0.5 h-3 w-3 shrink-0" />
                            Donasi di atas Rp 1.000.000 wajib menyertakan nama asli donatur sesuai prinsip transparansi dana publik.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4">
                        <div class="flex items-start gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-700 shadow-sm">
                                <x-icon name="shield-check" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="text-[11px] font-bold text-emerald-900">Kepatuhan PUB terverifikasi</p>
                                <p class="mt-1 text-[10px] leading-relaxed text-emerald-800">
                                    Digalang oleh <strong class="font-semibold">{{ $campaign->user?->organization_name }}</strong>.
                                    Nomor izin: <span class="font-mono">{{ $campaign->user?->legal_permit_number }}</span>.
                                    Donasi ditutup otomatis saat masa aktif berakhir.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    {{-- Donation modal --}}
    @if ($showDonationModal)
        <div class="fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-4"
             role="dialog" aria-modal="true" aria-label="Formulir donasi"
             x-data="{
                 init() { document.body.style.overflow = 'hidden'; },
                 destroy() { document.body.style.overflow = ''; }
             }">
            <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" wire:click="closeDonation"></div>
            <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
                <livewire:donation-modal :campaign-id="$campaign->id" :key="'donation-modal-'.$campaign->id" />
            </div>
        </div>
    @endif
</div>
