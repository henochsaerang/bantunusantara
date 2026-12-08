@props(['campaign'])

@php
    $isUrgent = $campaign->is_urgent;
    $closed = $campaign->is_expired || $campaign->status === 'closed';
    $progress = $campaign->progress_percentage;
    $fatalities = (int) ($campaign->fatalities_total ?? 0);
    $injured = (int) ($campaign->injured_total ?? 0);
    $displaced = (int) ($campaign->displaced_total ?? 0);
    $categoryIcon = config("bantunusantara.categories.{$campaign->category}.icon", 'heart');
@endphp

<article {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-md']) }}>
    <a href="{{ route('campaigns.show', $campaign) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100">
        @if ($campaign->cover_url)
            <img src="{{ $campaign->cover_url }}" alt="Dokumentasi lapangan: {{ $campaign->title }}"
                 loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03] {{ $closed ? 'grayscale' : '' }}">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-800 via-slate-900 to-emerald-950">
                <x-icon :name="$categoryIcon" class="h-16 w-16 text-white/20" />
            </div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>

        <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-3.5">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/95 px-2.5 py-1 text-[10px] font-bold text-slate-700 shadow-sm backdrop-blur">
                <x-icon :name="$categoryIcon" class="h-3 w-3 text-emerald-600" />
                {{ $campaign->category_label }}
            </span>

            @if ($isUrgent && ! $closed)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-600 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white shadow-sm">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-white"></span>
                    </span>
                    Darurat
                </span>
            @elseif ($closed)
                <span class="inline-flex items-center gap-1 rounded-full bg-slate-900/80 px-2.5 py-1 text-[10px] font-bold text-slate-200 backdrop-blur">
                    <x-icon name="lock" class="h-3 w-3" /> Ditutup
                </span>
            @else
                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200/40 bg-emerald-600/90 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur">
                    <x-icon name="shield-check" class="h-3 w-3" /> Terverifikasi
                </span>
            @endif
        </div>

        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-2 p-3.5">
            <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-white/90">
                <x-icon name="map-pin" class="h-3.5 w-3.5" />
                {{ \Illuminate\Support\Str::limit($campaign->location_name, 38) }}
            </span>
            @if (! $closed)
                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-white/15 px-2 py-1 text-[10px] font-semibold text-white backdrop-blur">
                    <x-icon name="clock" class="h-3 w-3" /> {{ $campaign->days_remaining }} hari
                </span>
            @endif
        </div>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-1.5 text-[10px] font-semibold">
            <x-icon name="shield-check" class="h-3.5 w-3.5 shrink-0 text-emerald-600" />
            <span class="truncate text-slate-600">{{ $campaign->user?->organization_name ?: 'Relawan Terverifikasi' }}</span>
            <span class="shrink-0 rounded-full bg-emerald-50 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-700">Legal</span>
        </div>

        <h3 class="mt-2.5 line-clamp-2 font-display text-[17px] font-bold leading-snug text-slate-900">
            <a href="{{ route('campaigns.show', $campaign) }}" class="transition hover:text-emerald-700">{{ $campaign->title }}</a>
        </h3>

        <div class="mt-4 grid grid-cols-3 gap-2 rounded-xl border border-slate-100 bg-slate-50/80 p-2.5">
            <div>
                <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Meninggal</p>
                <p class="mt-0.5 font-display text-sm font-extrabold tabular-nums text-rose-600">{{ angka($fatalities) }}</p>
            </div>
            <div class="border-l border-slate-200 pl-2.5">
                <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Luka</p>
                <p class="mt-0.5 font-display text-sm font-extrabold tabular-nums text-amber-600">{{ angka($injured) }}</p>
            </div>
            <div class="border-l border-slate-200 pl-2.5">
                <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Mengungsi</p>
                <p class="mt-0.5 font-display text-sm font-extrabold tabular-nums text-sky-700">{{ angka($displaced) }}</p>
            </div>
        </div>

        <div class="mt-4">
            <div class="flex items-end justify-between gap-2">
                <div>
                    <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Terkumpul</p>
                    <p class="font-display text-base font-extrabold tabular-nums text-slate-900">{{ rupiah_compact($campaign->collected_amount) }}</p>
                </div>
                <p class="text-right text-[10px] text-slate-400">
                    <span class="tabular-nums">{{ persen($progress) }}</span><br>
                    dari {{ rupiah_compact($campaign->target_amount) }}
                </p>
            </div>
            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $isUrgent ? 'bg-gradient-to-r from-rose-500 to-rose-600' : 'bg-gradient-to-r from-emerald-500 to-emerald-600' }}"
                     style="width: {{ max(2, $progress) }}%"></div>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5">
            <span class="inline-flex items-center gap-1.5 text-[10px] text-slate-500">
                <x-icon name="users" class="h-3.5 w-3.5 text-slate-400" />
                <span class="tabular-nums font-semibold text-slate-600">{{ angka($campaign->paid_donations_count ?? 0) }}</span> donatur
            </span>
            <a href="{{ route('campaigns.show', $campaign) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 transition group-hover:gap-1.5 hover:text-emerald-800">
                Buka live tracker <x-icon name="arrow-right" class="h-3.5 w-3.5" />
            </a>
        </div>
    </div>
</article>
