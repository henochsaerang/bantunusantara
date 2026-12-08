<div>
    {{-- =========================================================
         HERO — Crisis Command Center
    ========================================================== --}}
    <section class="relative overflow-hidden bg-slate-950">
        <div class="absolute inset-0 bn-hero-grid opacity-30"></div>
        <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-1/3 h-96 w-96 rounded-full bg-rose-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-24 pt-14 sm:px-6 lg:px-8 lg:pt-20">
            <div class="grid items-start gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="inline-flex flex-wrap items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-300 backdrop-blur">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-600"></span>
                        </span>
                        LIVE TRACKER TERVERIFIKASI
                        <span class="text-white/20">•</span>
                        <span class="text-slate-300">UU PDP &amp; PUB READY</span>
                    </div>

                    <h1 class="mt-6 max-w-2xl font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-[3.4rem]">
                        Bantuan darurat yang <span class="text-emerald-400">cepat</span>, dana yang <span class="text-emerald-400">tercatat</span>, data yang <span class="text-emerald-400">dapat diaudit</span>.
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-[15px]">
                        BantuNusantara mempertemukan relawan terverifikasi, donatur, dan publik dalam satu ruang krisis: kronologi lapangan real-time, statistik korban agregat, serta penyaluran dana yang dilengkapi bukti dan jejak audit.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#kampanye" class="bn-btn-rose px-5 py-3 text-sm">
                            <x-icon name="heart" class="h-4 w-4" />
                            Lihat Kampanye Darurat
                        </a>
                        <a href="#kepercayaan" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/10">
                            <x-icon name="shield-check" class="h-4 w-4 text-emerald-400" />
                            Cara Kami Menjaga Kepercayaan
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-[11px] text-slate-400">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Organisasi berbadan hukum</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="lock" class="h-3.5 w-3.5 text-emerald-400" /> Data pribadi terenkripsi</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="document" class="h-3.5 w-3.5 text-emerald-400" /> Dokumen rujukan wajib</span>
                    </div>
                </div>

                {{-- Command center status card --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-5 shadow-2xl shadow-slate-950/40 backdrop-blur-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Crisis Command Center</p>
                                <h2 class="mt-1 font-display text-lg font-bold text-white">Status nasional</h2>
                            </div>
                            <span class="flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-2.5 py-1 text-[10px] font-bold text-emerald-300">
                                <x-icon name="signal" class="h-3.5 w-3.5" /> LIVE
                            </span>
                        </div>

                        <dl class="mt-5 space-y-3">
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-xs text-slate-400">Kampanye aktif</dt>
                                <dd class="font-display text-sm font-bold tabular-nums text-white">{{ angka($stats['active_campaigns']) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-xs text-slate-400">Laporan dampak terverifikasi</dt>
                                <dd class="font-display text-sm font-bold tabular-nums text-white">{{ angka($stats['verified_reports']) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-xs text-slate-400">Posko &amp; RS terdata</dt>
                                <dd class="font-display text-sm font-bold tabular-nums text-white">{{ angka($stats['posts']) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-xs text-slate-400">Sinkronisasi terakhir</dt>
                                <dd class="text-[11px] font-semibold tabular-nums text-emerald-300">{{ \Illuminate\Support\Carbon::parse($syncedAt)->format('H:i:s') }} WITA</dd>
                            </div>
                        </dl>

                        <div class="mt-5 grid grid-cols-2 gap-2">
                            <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-2 text-[10px] font-medium text-slate-300">
                                <x-icon name="shield-check" class="mb-1 h-3.5 w-3.5 text-emerald-400" /><br>Legalitas PUB
                            </span>
                            <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-2 text-[10px] font-medium text-slate-300">
                                <x-icon name="lock" class="mb-1 h-3.5 w-3.5 text-emerald-400" /><br>Perlindungan PDP
                            </span>
                        </div>

                        <p class="mt-4 text-[10px] leading-relaxed text-slate-500">
                            Channel publik <code class="rounded bg-white/10 px-1 py-0.5 text-[9px] text-emerald-300">crisis-global</code> —
                            diperbarui otomatis saat moderator memverifikasi laporan dampak atau donasi baru diterima.
                        </p>
                    </div>
                </div>
            </div>

            {{-- National real-time statistics --}}
            <div class="mt-12 grid gap-4 sm:grid-cols-3">
                @php
                    $heroCards = [
                        [
                            'label' => 'Total Dana Tersalurkan',
                            'value' => rupiah_compact($stats['disbursed']),
                            'unit' => null,
                            'sub' => 'Dana yang telah disalurkan & diaudit',
                            'raw' => rupiah($stats['disbursed']),
                            'icon' => 'banknote',
                            'tile' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        ],
                        [
                            'label' => 'Total Pengungsi Terdata',
                            'value' => angka($stats['displaced']),
                            'unit' => 'jiwa',
                            'sub' => 'Agregat laporan dampak terverifikasi',
                            'raw' => angka($stats['displaced']).' pengungsi terdata',
                            'icon' => 'users',
                            'tile' => 'bg-sky-50 text-sky-700 border-sky-100',
                        ],
                        [
                            'label' => 'Total Posko Aktif',
                            'value' => angka($stats['posts']),
                            'unit' => 'titik',
                            'sub' => 'Posko & fasilitas kesehatan terverifikasi',
                            'raw' => angka($stats['posts']).' posko aktif',
                            'icon' => 'map-pin',
                            'tile' => 'bg-rose-50 text-rose-700 border-rose-100',
                        ],
                    ];
                @endphp

                @foreach ($heroCards as $card)
                    <div class="rounded-2xl border border-white/10 bg-white p-5 shadow-xl shadow-slate-950/20">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">{{ $card['label'] }}</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl border {{ $card['tile'] }}">
                                <x-icon :name="$card['icon']" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-3 font-display text-2xl font-extrabold tabular-nums tracking-tight text-slate-900" title="{{ $card['raw'] }}">
                            {{ $card['value'] }}@if ($card['unit'])<span class="ml-1 text-sm font-bold text-slate-400">{{ $card['unit'] }}</span>@endif
                        </p>
                        <p class="mt-1 text-[10px] text-slate-400">{{ $card['sub'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Compliance strip --}}
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p class="flex items-start gap-2 text-[11px] leading-relaxed text-slate-500 sm:items-center">
                <x-icon name="lock" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600 sm:mt-0" />
                <span><strong class="font-semibold text-slate-700">Legal Compliance by Design</strong> — verifikasi otoritatif, enkripsi data pribadi, dan audit trail aktif.</span>
            </p>
            <div class="flex flex-wrap gap-1.5">
                <span class="bn-badge border-emerald-200 bg-emerald-50 text-emerald-700">Permensos 8/2021</span>
                <span class="bn-badge border-sky-200 bg-sky-50 text-sky-700">UU PDP 27/2022</span>
                <span class="bn-badge border-amber-200 bg-amber-50 text-amber-800">UU ITE — Anti-Hoaks</span>
            </div>
        </div>
    </div>

    {{-- =========================================================
         CAMPAIGN LIST
    ========================================================== --}}
    <section id="kampanye" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-700">
                    <span class="h-px w-6 bg-emerald-600"></span> Respons Krisis Aktif
                </div>
                <h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Kampanye kemanusiaan terverifikasi</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-500">
                    Setiap kampanye telah melewati verifikasi legalitas organisasi. Statistik dampak hanya dihitung dari laporan berstatus terverifikasi.
                </p>
            </div>

            <div class="w-full lg:w-80">
                <label for="campaign-search" class="sr-only">Cari kampanye</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input id="campaign-search" type="search" wire:model.live.debounce.400ms="search"
                           placeholder="Cari lokasi, kampanye, atau lembaga…"
                           class="bn-input pl-10 pr-10">
                    <span wire:loading wire:target="search" class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-4 w-4 animate-spin text-emerald-600" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </span>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="mt-7 flex flex-col gap-3 border-y border-slate-200 py-3.5 lg:flex-row lg:items-center lg:justify-between">
            <div class="bn-scrollbar flex items-center gap-1.5 overflow-x-auto pb-1">
                <button type="button" wire:click="setCategory('all')"
                        @class(['inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition', 'bg-slate-900 text-white shadow-sm' => $category === 'all', 'border border-slate-200 bg-white text-slate-600 hover:border-slate-300' => $category !== 'all'])>
                    Semua kategori
                </button>
                @foreach ($categories as $key => $meta)
                    <button type="button" wire:click="setCategory('{{ $key }}')"
                            @class(['inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition', 'bg-slate-900 text-white shadow-sm' => $category === $key, 'border border-slate-200 bg-white text-slate-600 hover:border-slate-300' => $category !== $key])>
                        <x-icon :name="$meta['icon']" class="h-3.5 w-3.5" />
                        {{ $meta['label'] }}
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
                <span class="mr-1 hidden items-center gap-1 text-[10px] font-semibold uppercase tracking-wide text-slate-400 sm:inline-flex">
                    <x-icon name="filter" class="h-3.5 w-3.5" /> Filter
                </span>
                @foreach ([
                    'all' => ['label' => 'Semua', 'count' => $counts['all']],
                    'urgent' => ['label' => 'Darurat', 'count' => $counts['urgent']],
                    'verified' => ['label' => 'Terverifikasi', 'count' => $counts['verified']],
                ] as $key => $item)
                    <button type="button" wire:click="setFilter('{{ $key }}')"
                            @class([
                                'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-[11px] font-semibold transition',
                                'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' => $filter === $key,
                                'text-slate-500 hover:bg-slate-100 hover:text-slate-800' => $filter !== $key,
                            ])>
                        {{ $item['label'] }}
                        <span class="rounded-full px-1.5 py-0.5 text-[9px] tabular-nums {{ $filter === $key ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">{{ $item['count'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between text-[11px] text-slate-400">
            <p>
                Menampilkan <span class="font-semibold tabular-nums text-slate-600">{{ $campaigns->count() }}</span> kampanye
                @if ($search !== '') untuk <span class="font-semibold text-slate-600">"{{ $search }}"</span> @endif
            </p>
            @if ($category !== 'all' || $filter !== 'all' || $search !== '')
                <button type="button" wire:click="clearFilters" class="inline-flex items-center gap-1 font-semibold text-slate-500 hover:text-slate-800">
                    <x-icon name="refresh" class="h-3 w-3" /> Reset filter
                </button>
            @endif
        </div>

        {{-- Campaign grid --}}
        <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($campaigns as $campaign)
                <x-campaign-card :campaign="$campaign" wire:key="campaign-{{ $campaign->id }}" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="search" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-4 font-display text-base font-bold text-slate-900">Tidak ada kampanye yang cocok</h3>
                    <p class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-slate-500">
                        Coba ubah kata kunci, kategori, atau filter status. Kampanye baru akan muncul setelah lolos verifikasi moderator.
                    </p>
                    <button type="button" wire:click="clearFilters" class="bn-btn-outline mt-5 text-xs">
                        <x-icon name="refresh" class="h-4 w-4" /> Tampilkan semua kampanye
                    </button>
                </div>
            @endforelse

            @if ($campaigns->count() < 3 && $category === 'all' && $filter === 'all' && trim($search) === '')
                <div class="flex flex-col justify-between rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/50 p-6">
                    <div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-200 bg-white text-emerald-700 shadow-sm">
                            <x-icon name="megaphone" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-4 font-display text-base font-bold leading-snug text-slate-900">Krisis di lapangan belum terlihat publik?</h3>
                        <p class="mt-2 text-[11px] leading-relaxed text-slate-500">
                            Ajukan kampanye bersama organisasi berbadan hukum. Tim moderator memverifikasi legalitas, kronologi, dan laporan dampak sebelum tayang.
                        </p>
                        <ul class="mt-4 space-y-2">
                            @foreach ([
                                'Verifikasi legalitas organisasi (PUB)',
                                'Kronologi dengan sumber otoritatif',
                                'Bukti nota pada setiap pencairan dana',
                            ] as $item)
                                <li class="flex items-start gap-2 text-[10px] leading-relaxed text-slate-600">
                                    <x-icon name="check-circle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" />
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-5">
                        <div class="mb-4 flex flex-wrap gap-1.5">
                            <span class="bn-badge border-emerald-200 bg-white text-emerald-700">Legalitas PUB</span>
                            <span class="bn-badge border-sky-200 bg-white text-sky-700">Data agregat</span>
                            <span class="bn-badge border-amber-200 bg-white text-amber-800">Audit trail</span>
                        </div>
                        <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('volunteer.dashboard')) : route('register') }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 hover:text-emerald-900">
                            <x-icon name="plus" class="h-3.5 w-3.5" /> Ajukan kampanye kemanusiaan
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- =========================================================
         TRUST / COMPLIANCE LAYERS
    ========================================================== --}}
    <section id="kepercayaan" class="border-y border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl scroll-mt-24 px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-4">
                    <div class="text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-700">Kepatuhan Hukum</div>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        Perlindungan yang dirancang, bukan ditempel.
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        Lima lapisan perlindungan hukum dan etika diimplementasikan langsung pada alur data, validasi, dan audit sistem — bukan sekadar halaman syarat &amp; ketentuan.
                    </p>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                        <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wide text-slate-600">
                            <x-icon name="lock" class="h-4 w-4 text-emerald-600" /> Data minimization
                        </p>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            {{ config('bantunusantara.privacy_note') }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:col-span-8">
                    @php
                        $layers = [
                            [
                                'no' => '01',
                                'title' => 'Verifikasi Legalitas Penggalang',
                                'desc' => 'Organisasi wajib memiliki nama lembaga & nomor izin yang diverifikasi admin (Permensos No. 8/2021 tentang PUB). Kampanye tanpa legalitas tidak dapat tayang.',
                                'icon' => 'building',
                            ],
                            [
                                'no' => '02',
                                'title' => 'Anti-Pencucian Uang',
                                'desc' => 'Donasi anonim dibatasi maksimal Rp 1.000.000. Nominal lebih besar wajib menyertakan nama asli donatur. Pencairan dibatasi saldo tersedia.',
                                'icon' => 'banknote',
                            ],
                            [
                                'no' => '03',
                                'title' => 'Perlindungan Data Pribadi',
                                'desc' => 'Nomor telepon pengguna & donatur dienkripsi. Laporan korban hanya berisi angka agregat per posko, tanpa nama, NIK, atau alamat rumah.',
                                'icon' => 'lock',
                            ],
                            [
                                'no' => '04',
                                'title' => 'Anti-Hoaks & Ujaran Kebencian',
                                'desc' => 'Setiap laporan dampak wajib menyertakan sumber otoritatif dan dokumen rujukan sebelum disetujui. Konten live story melewati filter kata provokatif/SARA.',
                                'icon' => 'document',
                            ],
                            [
                                'no' => '05',
                                'title' => 'Etika Visual & Martabat Korban',
                                'desc' => 'Foto lapangan berstatus sensitif secara default, ditampilkan blur dan memerlukan konfirmasi pengguna sebelum dilihat. Dokumentasi tidak mengeksploitasi korban.',
                                'icon' => 'eye-off',
                            ],
                            [
                                'no' => 'AUDIT',
                                'title' => 'Jejak Audit Aktivitas',
                                'desc' => 'Seluruh aksi verifikasi organisasi, kampanye, laporan dampak, dan pencairan dana tercatat di activity log yang dapat diperiksa moderator.',
                                'icon' => 'clipboard-check',
                            ],
                        ];
                    @endphp

                    @foreach ($layers as $layer)
                        <div class="group rounded-2xl border border-slate-200/80 bg-white p-4 transition hover:border-emerald-200 hover:shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                    <x-icon :name="$layer['icon']" class="h-4 w-4" />
                                </span>
                                <span class="font-display text-[10px] font-extrabold tabular-nums tracking-wider text-slate-300">{{ $layer['no'] }}</span>
                            </div>
                            <h3 class="mt-3 font-display text-[13px] font-bold leading-snug text-slate-900">{{ $layer['title'] }}</h3>
                            <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500">{{ $layer['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================
         VOLUNTEER CTA
    ========================================================== --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-700 via-emerald-800 to-teal-900 p-8 shadow-xl shadow-emerald-950/10 sm:p-10">
            <div class="absolute inset-0 bn-dot-grid opacity-10"></div>
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-100">
                        <x-icon name="megaphone" class="h-3.5 w-3.5" /> Untuk Relawan Lapangan
                    </span>
                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                        Laporkan fakta, bukan asumsi. Galang bantuan dengan pertanggungjawaban.
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-emerald-100/80">
                        Daftarkan organisasi Anda, ajukan kampanye, unggah kronologi lapangan, dan lampirkan dokumen rujukan. Tim moderator memverifikasi sebelum data tampil ke publik.
                    </p>
                </div>
                <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('volunteer.dashboard') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-800 shadow-lg transition hover:bg-emerald-50">
                            Buka Dashboard <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-800 shadow-lg transition hover:bg-emerald-50">
                            Daftar sebagai Relawan <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/25 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</div>
