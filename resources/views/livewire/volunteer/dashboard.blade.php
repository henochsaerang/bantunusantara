<div>
    {{-- Header --}}
    <section class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="pointer-events-none absolute inset-0 bn-dot-grid opacity-40"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-emerald-100/60 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-700">
                        <span class="h-px w-6 bg-emerald-600"></span> Ruang Relawan
                    </div>
                    <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        Selamat datang, {{ $user->name }}
                    </h1>
                    <p class="mt-1.5 max-w-xl text-sm text-slate-500">
                        Kelola kampanye, publikasikan kronologi lapangan, dan laporkan dampak secara agregat dengan sumber yang dapat diverifikasi.
                    </p>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        @if ($user->is_verified_organization)
                            <span class="bn-badge border-emerald-200 bg-emerald-50 text-emerald-700">
                                <x-icon name="shield-check" class="h-3 w-3" /> {{ $user->organization_name }} · Organisasi terverifikasi
                            </span>
                        @else
                            <span class="bn-badge border-amber-200 bg-amber-50 text-amber-800">
                                <x-icon name="clock" class="h-3 w-3" /> Legalitas organisasi menunggu verifikasi
                            </span>
                        @endif
                        <span class="bn-badge border-slate-200 bg-slate-50 text-slate-500">
                            <x-icon name="user" class="h-3 w-3" /> {{ $user->name }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('home') }}" class="bn-btn-outline text-xs">
                        <x-icon name="globe" class="h-4 w-4" /> Lihat situs publik
                    </a>
                    <button type="button" wire:click="setTab('campaigns')" class="bn-btn-emerald text-xs">
                        <x-icon name="plus" class="h-4 w-4" /> Ajukan kampanye
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4">
                <p class="flex items-center gap-2 text-[11px] font-bold text-rose-800">
                    <x-icon name="alert-triangle" class="h-4 w-4" />
                    {{ $errors->count() }} data perlu diperbaiki
                </p>
                <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-[10px] leading-relaxed text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Summary --}}
        <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
            @php
                $summaryCards = [
                    ['label' => 'Kampanye aktif', 'value' => angka($summary['active']), 'sub' => $summary['campaigns'].' total kampanye', 'icon' => 'flag', 'tile' => 'bg-emerald-50 text-emerald-700 border-emerald-100'],
                    ['label' => 'Dana terkumpul', 'value' => rupiah_compact($summary['collected']), 'sub' => 'Donasi berstatus paid', 'icon' => 'heart', 'tile' => 'bg-rose-50 text-rose-700 border-rose-100'],
                    ['label' => 'Laporan terverifikasi', 'value' => angka($summary['verified_reports']), 'sub' => 'Hanya angka agregat', 'icon' => 'clipboard-check', 'tile' => 'bg-sky-50 text-sky-700 border-sky-100'],
                    ['label' => 'Saldo tersedia', 'value' => rupiah_compact($summary['available']), 'sub' => 'Dana belum dicairkan', 'icon' => 'wallet', 'tile' => 'bg-amber-50 text-amber-800 border-amber-100'],
                ];
            @endphp
            @foreach ($summaryCards as $card)
                <div class="bn-card p-4">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">{{ $card['label'] }}</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg border {{ $card['tile'] }}">
                            <x-icon :name="$card['icon']" class="h-4 w-4" />
                        </span>
                    </div>
                    <p class="mt-2 font-display text-lg font-extrabold tabular-nums tracking-tight text-slate-900 sm:text-xl">{{ $card['value'] }}</p>
                    <p class="mt-0.5 text-[9px] text-slate-400">{{ $card['sub'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Tabs --}}
        <div class="bn-scrollbar mt-6 flex gap-1 overflow-x-auto rounded-xl border border-slate-200 bg-slate-100/80 p-1.5">
            @foreach ([
                'overview' => ['label' => 'Ringkasan', 'icon' => 'home'],
                'campaigns' => ['label' => 'Kampanye', 'icon' => 'flag'],
                'live' => ['label' => 'Live Story', 'icon' => 'megaphone'],
                'impact' => ['label' => 'Laporan Dampak', 'icon' => 'document'],
                'disbursement' => ['label' => 'Pencairan Dana', 'icon' => 'wallet'],
                'organization' => ['label' => 'Organisasi', 'icon' => 'building'],
            ] as $key => $tabMeta)
                <button type="button" wire:click="setTab('{{ $key }}')"
                        @class(['bn-tab shrink-0', 'bn-tab-active' => $tab === $key])>
                    <x-icon :name="$tabMeta['icon']" class="h-4 w-4" />
                    {{ $tabMeta['label'] }}
                    @if ($key === 'campaigns')
                        <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold tabular-nums text-slate-500">{{ $summary['campaigns'] }}</span>
                    @endif
                </button>
            @endforeach
        </div>

        <div class="mt-6">
            {{-- =====================================================
                 OVERVIEW
            ====================================================== --}}
            @if ($tab === 'overview')
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="space-y-6 lg:col-span-2">
                        <div class="bn-card overflow-hidden">
                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                                <div>
                                    <h2 class="font-display text-base font-bold text-slate-900">Kampanye saya</h2>
                                    <p class="text-[10px] text-slate-400">Status publikasi dan progres dana terkini.</p>
                                </div>
                                <button type="button" wire:click="setTab('campaigns')" class="text-[10px] font-bold text-emerald-700 hover:text-emerald-800">Kelola →</button>
                            </div>

                            @forelse ($campaigns->take(3) as $campaign)
                                <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 p-4 last:border-b-0">
                                    <div class="h-14 w-20 shrink-0 overflow-hidden rounded-lg bg-slate-100">
                                        @if ($campaign->cover_url)
                                            <img src="{{ $campaign->cover_url }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-slate-300"><x-icon name="photo" class="h-5 w-5" /></div>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="bn-badge {{ $campaign->status_badge_class }}">{{ $campaign->status_label }}</span>
                                            <span class="text-[9px] text-slate-400">{{ $campaign->category_label }}</span>
                                        </div>
                                        <a href="{{ route('campaigns.show', $campaign) }}" class="mt-1 block truncate text-xs font-bold text-slate-800 hover:text-emerald-700">{{ $campaign->title }}</a>
                                        <div class="mt-1.5 flex items-center gap-2">
                                            <div class="h-1.5 w-24 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full bg-emerald-500" style="width: {{ max(2, $campaign->progress_percentage) }}%"></div>
                                            </div>
                                            <span class="text-[9px] font-semibold tabular-nums text-slate-500">{{ persen($campaign->progress_percentage) }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-display text-xs font-extrabold tabular-nums text-slate-900">{{ rupiah_compact($campaign->collected_amount) }}</p>
                                        <p class="text-[9px] tabular-nums text-slate-400">{{ angka($campaign->paid_donations_count) }} donatur</p>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center">
                                    <x-icon name="flag" class="mx-auto h-7 w-7 text-slate-300" />
                                    <p class="mt-2 text-xs font-semibold text-slate-600">Belum ada kampanye</p>
                                    <button type="button" wire:click="setTab('campaigns')" class="bn-btn-emerald mt-3 text-xs">Ajukan kampanye pertama</button>
                                </div>
                            @endforelse
                        </div>

                        <div class="bn-card overflow-hidden">
                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                                <div>
                                    <h2 class="font-display text-base font-bold text-slate-900">Kronologi terbaru</h2>
                                    <p class="text-[10px] text-slate-400">Disiarkan real-time ke halaman kampanye.</p>
                                </div>
                                <span class="bn-badge border-rose-200 bg-rose-50 text-rose-700">
                                    <span class="relative flex h-1.5 w-1.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400"></span><span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-rose-600"></span></span>
                                    LIVE
                                </span>
                            </div>
                            @forelse ($stories->take(4) as $story)
                                <div class="border-b border-slate-100 p-4 last:border-b-0">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">{{ $story->campaign?->title }}</p>
                                            <a href="{{ route('campaigns.show', $story->campaign) }}?tab=story" class="mt-0.5 block truncate text-xs font-bold text-slate-800 hover:text-emerald-700">{{ $story->title }}</a>
                                            <p class="mt-0.5 text-[10px] text-slate-400">{{ $story->post_location }} · {{ $story->source_verification }}</p>
                                        </div>
                                        <span class="shrink-0 text-[9px] tabular-nums text-slate-400">{{ tanggal($story->incident_time) }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="p-6 text-center text-[11px] text-slate-400">Belum ada kronologi lapangan.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-emerald-700 shadow-sm">
                                    <x-icon name="shield-check" class="h-4 w-4" />
                                </span>
                                <div>
                                    <p class="text-xs font-bold text-emerald-900">Status legalitas organisasi</p>
                                    @if ($user->is_verified_organization)
                                        <p class="mt-1 text-[10px] leading-relaxed text-emerald-800">
                                            Terverifikasi sejak {{ tanggal($user->organization_verified_at) }}. Kampanye Anda dapat diajukan dan tayang setelah persetujuan moderator.
                                        </p>
                                    @else
                                        <p class="mt-1 text-[10px] leading-relaxed text-amber-800">
                                            Belum terverifikasi. Kampanye tetap dapat diajukan, namun <strong class="font-semibold">tidak akan tayang</strong> sebelum admin memverifikasi legalitas.
                                        </p>
                                        <button type="button" wire:click="setTab('organization')" class="mt-2 text-[10px] font-bold text-emerald-800 underline underline-offset-2">Lengkapi profil organisasi →</button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="bn-card p-5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Alur kepatuhan</h3>
                            <ol class="mt-3 space-y-3">
                                @foreach ([
                                    ['no' => '1', 'title' => 'Lengkapi legalitas', 'desc' => 'Nama lembaga & nomor izin PUB.'],
                                    ['no' => '2', 'title' => 'Ajukan kampanye', 'desc' => 'Status menunggu verifikasi moderator.'],
                                    ['no' => '3', 'title' => 'Posting lapangan', 'desc' => 'Setelah kampanye tayang, unggah kronologi & sumber.'],
                                    ['no' => '4', 'title' => 'Laporan & pencairan', 'desc' => 'Lampirkan dokumen rujukan dan bukti nota.'],
                                ] as $step)
                                    <li class="flex items-start gap-2.5">
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-900 text-[9px] font-bold text-white">{{ $step['no'] }}</span>
                                        <div>
                                            <p class="text-[11px] font-semibold text-slate-800">{{ $step['title'] }}</p>
                                            <p class="text-[9px] leading-relaxed text-slate-400">{{ $step['desc'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </div>

                        <div class="rounded-2xl border border-sky-200 bg-sky-50/80 p-4">
                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide text-sky-800">
                                <x-icon name="lock" class="h-3.5 w-3.5" /> Pengingat UU PDP
                            </p>
                            <p class="mt-1.5 text-[10px] leading-relaxed text-sky-900">
                                Jangan pernah memasukkan nama korban, NIK, alamat rumah, atau foto yang dapat mengidentifikasi korban. Cukup angka agregat per posko.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- =====================================================
                 CAMPAIGNS
            ====================================================== --}}
            @if ($tab === 'campaigns')
                @if (! $user->is_verified_organization)
                    <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[11px] leading-relaxed text-amber-900">
                        <x-icon name="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0" />
                        <p>
                            <strong class="font-semibold">Organisasi belum terverifikasi.</strong>
                            Kampanye dapat diajukan sebagai draft, tetapi tidak akan tayang dan tidak dapat menerima donasi sampai admin memverifikasi legalitas organisasi Anda.
                            <button type="button" wire:click="setTab('organization')" class="font-bold underline underline-offset-2">Lengkapi sekarang</button>.
                        </p>
                    </div>
                @endif

                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="bn-card p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h2 class="font-display text-lg font-extrabold text-slate-900">
                                        {{ $editingCampaignId ? 'Perbarui kampanye' : 'Ajukan kampanye baru' }}
                                    </h2>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        @if ($editingCampaignId)
                                            Perubahan akan mengembalikan kampanye ke antrean <span class="font-semibold text-amber-700">Menunggu Verifikasi</span>.
                                        @else
                                            Kampanye akan berstatus <span class="font-semibold text-amber-700">Menunggu Verifikasi</span> hingga disetujui moderator.
                                        @endif
                                    </p>
                                </div>
                                <span class="hidden rounded-lg bg-slate-50 p-2 text-slate-400 sm:block"><x-icon name="flag" class="h-4 w-4" /></span>
                            </div>

                            @if ($editingCampaignId)
                                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5">
                                    <p class="text-[10px] leading-relaxed text-amber-900">
                                        <strong class="font-semibold">Mode edit.</strong> Anda sedang memperbarui kampanye #{{ $editingCampaignId }}.
                                    </p>
                                    <button type="button" wire:click="cancelCampaignEdit" class="text-[10px] font-bold text-amber-900 underline underline-offset-2 hover:text-amber-950">
                                        Batalkan edit
                                    </button>
                                </div>
                            @endif

                            <form wire:submit="saveCampaign" class="mt-5 space-y-4">
                                <div>
                                    <label for="campaign-title" class="bn-label">Judul kampanye</label>
                                    <input id="campaign-title" type="text" wire:model="campaignForm.title" class="bn-input" placeholder="Contoh: Gempa Cianjur — Hunian Sementara & Trauma Healing">
                                    <x-input-error for="campaignForm.title" />
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="campaign-category" class="bn-label">Kategori</label>
                                        <select id="campaign-category" wire:model="campaignForm.category" class="bn-input">
                                            @foreach ($categories as $key => $meta)
                                                <option value="{{ $key }}">{{ $meta['label'] }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error for="campaignForm.category" />
                                    </div>
                                    <div>
                                        <label for="campaign-target" class="bn-label">Target dana (Rp)</label>
                                        <input id="campaign-target" type="number" min="1000000" step="100000" wire:model="campaignForm.target_amount" class="bn-input tabular-nums" placeholder="500000000">
                                        <x-input-error for="campaignForm.target_amount" />
                                    </div>
                                </div>

                                <div>
                                    <label for="campaign-location" class="bn-label">Lokasi / wilayah</label>
                                    <input id="campaign-location" type="text" wire:model="campaignForm.location_name" class="bn-input" placeholder="Cugenang, Kabupaten Cianjur, Jawa Barat">
                                    <x-input-error for="campaignForm.location_name" />
                                </div>

                                <div class="grid gap-4 sm:grid-cols-3">
                                    <div>
                                        <label for="campaign-lat" class="bn-label">Latitude</label>
                                        <input id="campaign-lat" type="text" wire:model="campaignForm.latitude" class="bn-input tabular-nums" placeholder="-6.8169">
                                        <x-input-error for="campaignForm.latitude" />
                                    </div>
                                    <div>
                                        <label for="campaign-lng" class="bn-label">Longitude</label>
                                        <input id="campaign-lng" type="text" wire:model="campaignForm.longitude" class="bn-input tabular-nums" placeholder="107.1425">
                                        <x-input-error for="campaignForm.longitude" />
                                    </div>
                                    <div>
                                        <label for="campaign-expired" class="bn-label">Berakhir pada</label>
                                        <input id="campaign-expired" type="datetime-local" wire:model="campaignForm.expired_at" class="bn-input">
                                        <x-input-error for="campaignForm.expired_at" />
                                    </div>
                                </div>

                                <div>
                                    <label for="campaign-description" class="bn-label">Deskripsi &amp; rencana penggunaan dana</label>
                                    <textarea id="campaign-description" rows="5" wire:model="campaignForm.description" class="bn-input resize-y" placeholder="Jelaskan situasi lapangan, kebutuhan mendesak, rencana penyaluran, dan mekanisme pertanggungjawaban…"></textarea>
                                    <x-input-error for="campaignForm.description" />
                                </div>

                                <div>
                                    <label for="campaign-cover" class="bn-label">Foto cover <span class="font-normal normal-case text-slate-400">(opsional, maks. 4 MB)</span></label>
                                    <input id="campaign-cover" type="file" wire:model="cover" accept="image/*"
                                           class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-xs text-slate-500 file:mr-3 file:rounded-l-xl file:border-0 file:bg-emerald-50 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                                    <div wire:loading wire:target="cover" class="mt-1 text-[10px] text-emerald-700">Mengunggah…</div>
                                    @if ($cover)
                                        <img src="{{ $cover->temporaryUrl() }}" alt="Pratinjau cover" class="mt-2 h-28 w-full rounded-lg object-cover">
                                    @endif
                                    <x-input-error for="cover" />
                                </div>

                                <button type="submit" class="bn-btn-emerald w-full py-3" wire:loading.attr="disabled" wire:target="saveCampaign">
                                    <span wire:loading.remove wire:target="saveCampaign" class="inline-flex items-center gap-2">
                                        <x-icon name="arrow-right" class="h-4 w-4" />
                                        {{ $editingCampaignId ? 'Simpan & ajukan ulang verifikasi' : 'Ajukan kampanye untuk verifikasi' }}
                                    </span>
                                    <span wire:loading wire:target="saveCampaign">Mengirim pengajuan…</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="bn-card p-5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Syarat publikasi</h3>
                            <ul class="mt-3 space-y-3">
                                @foreach ([
                                    'Legalitas organisasi (nama lembaga + nomor izin) terverifikasi admin.',
                                    'Deskripsi memuat kebutuhan nyata dan rencana penggunaan dana.',
                                    'Masa aktif maksimal '.(int) config('bantunusantara.max_campaign_days').' hari dan tidak melewati batas.',
                                    'Posting lapangan wajib menyebut sumber konfirmasi otoritatif.',
                                    'Laporan dampak & pencairan wajib disertai dokumen/bukti.',
                                ] as $rule)
                                    <li class="flex items-start gap-2 text-[10px] leading-relaxed text-slate-600">
                                        <x-icon name="check-circle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" />
                                        {{ $rule }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-4">
                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide text-rose-800">
                                <x-icon name="alert-triangle" class="h-3.5 w-3.5" /> Sanksi hoaks
                            </p>
                            <p class="mt-1.5 text-[10px] leading-relaxed text-rose-900">
                                Informasi palsu atau menyesatkan dapat dikenai sanksi UU ITE. Admin dapat menolak atau menutup kampanye yang tidak dapat dipertanggungjawabkan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bn-card mt-6 overflow-hidden">
                    <div class="border-b border-slate-100 px-5 py-3.5">
                        <h2 class="font-display text-base font-bold text-slate-900">Daftar kampanye</h2>
                        <p class="text-[10px] text-slate-400">Seluruh kampanye milik akun Anda, termasuk draft dan arsip.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="bn-table">
                            <thead>
                                <tr>
                                    <th>Kampanye</th>
                                    <th>Status</th>
                                    <th>Dana</th>
                                    <th>Berakhir</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($campaigns as $campaign)
                                    <tr wire:key="vol-campaign-{{ $campaign->id }}">
                                        <td>
                                            <p class="text-xs font-semibold text-slate-800">{{ $campaign->title }}</p>
                                            <p class="mt-0.5 text-[10px] text-slate-400">{{ $campaign->location_name }}</p>
                                        </td>
                                        <td><span class="bn-badge {{ $campaign->status_badge_class }}">{{ $campaign->status_label }}</span></td>
                                        <td>
                                            <p class="text-xs font-semibold tabular-nums text-slate-800">{{ rupiah($campaign->collected_amount) }}</p>
                                            <p class="text-[9px] tabular-nums text-slate-400">dari {{ rupiah_compact($campaign->target_amount) }}</p>
                                        </td>
                                        <td>
                                            <p class="text-[10px] tabular-nums text-slate-600">{{ tanggal($campaign->expired_at) }}</p>
                                            <p class="text-[9px] text-slate-400">{{ $campaign->days_remaining }} hari lagi</p>
                                        </td>
                                        <td class="text-right">
                                            <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                                <a href="{{ route('campaigns.show', $campaign) }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 hover:text-emerald-800">
                                                    Lihat <x-icon name="arrow-up-right" class="h-3 w-3" />
                                                </a>
                                                @if (in_array($campaign->status, ['pending', 'rejected'], true))
                                                    <button type="button" wire:click="editCampaign({{ $campaign->id }})" class="text-[10px] font-bold text-sky-700 hover:text-sky-800">
                                                        Edit
                                                    </button>
                                                    <button type="button" wire:click="deleteCampaign({{ $campaign->id }})"
                                                            wire:confirm="Tarik kampanye ini dari antrean verifikasi? Tindakan ini akan menghapus kampanye dari daftar."
                                                            class="text-[10px] font-bold text-rose-600 hover:text-rose-700">
                                                        Tarik
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada kampanye.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- =====================================================
                 LIVE STORY
            ====================================================== --}}
            @if ($tab === 'live')
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="bn-card p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h2 class="font-display text-lg font-extrabold text-slate-900">Posting kronologi lapangan</h2>
                                    <p class="mt-0.5 text-[11px] text-slate-500">Disiarkan real-time ke channel <code class="rounded bg-slate-100 px-1 text-[10px]">campaign.{id}</code> melalui Laravel Reverb.</p>
                                </div>
                                <span class="hidden rounded-lg bg-rose-50 p-2 text-rose-600 sm:block"><x-icon name="megaphone" class="h-4 w-4" /></span>
                            </div>

                            @if ($activeCampaigns->isEmpty())
                                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-[11px] leading-relaxed text-amber-900">
                                    Belum ada kampanye aktif. Kronologi hanya dapat diposting pada kampanye yang sudah terverifikasi dan belum kedaluwarsa.
                                </div>
                            @else
                                <form wire:submit="postStory" class="mt-5 space-y-4">
                                    <div>
                                        <label for="story-campaign" class="bn-label">Kampanye</label>
                                        <select id="story-campaign" wire:model="storyForm.campaign_id" class="bn-input">
                                            <option value="">Pilih kampanye aktif…</option>
                                            @foreach ($activeCampaigns as $campaign)
                                                <option value="{{ $campaign->id }}">{{ $campaign->title }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error for="storyForm.campaign_id" />
                                    </div>

                                    <div>
                                        <label for="story-title" class="bn-label">Judul kronologi</label>
                                        <input id="story-title" type="text" wire:model="storyForm.title" class="bn-input" placeholder="Contoh: Distribusi air bersih tahap kedua untuk 420 keluarga">
                                        <x-input-error for="storyForm.title" />
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="story-location" class="bn-label">Titik posko</label>
                                            <input id="story-location" type="text" wire:model="storyForm.post_location" class="bn-input" placeholder="Posko Induk Wamena Kota">
                                            <x-input-error for="storyForm.post_location" />
                                        </div>
                                        <div>
                                            <label for="story-time" class="bn-label">Waktu kejadian</label>
                                            <input id="story-time" type="datetime-local" wire:model="storyForm.incident_time" class="bn-input">
                                            <x-input-error for="storyForm.incident_time" />
                                        </div>
                                    </div>

                                    <div>
                                        <label for="story-source" class="bn-label">Sumber konfirmasi lapangan</label>
                                        <input id="story-source" type="text" wire:model="storyForm.source_verification" class="bn-input" placeholder="Contoh: Posko BPBD Kabupaten Jayawijaya">
                                        <p class="mt-1 text-[9px] text-slate-400">Wajib menyebut instansi/posko yang mengonfirmasi informasi.</p>
                                        <x-input-error for="storyForm.source_verification" />
                                    </div>

                                    <div>
                                        <label for="story-content" class="bn-label">Isi kronologi</label>
                                        <textarea id="story-content" rows="5" wire:model="storyForm.content" class="bn-input resize-y" placeholder="Tuliskan fakta lapangan: siapa yang terdampak, bantuan apa yang diberikan, kendala apa yang dihadapi…"></textarea>
                                        <p class="mt-1 text-[9px] text-slate-400">Gunakan bahasa netral. Filter otomatis menolak kata provokatif/SARA.</p>
                                        <x-input-error for="storyForm.content" />
                                    </div>

                                    <div>
                                        <label for="story-photos" class="bn-label">Foto dokumentasi <span class="font-normal normal-case text-slate-400">(opsional, maks. 4 foto)</span></label>
                                        <input id="story-photos" type="file" wire:model="storyPhotos" accept="image/*" multiple
                                               class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-xs text-slate-500 file:mr-3 file:rounded-l-xl file:border-0 file:bg-emerald-50 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                                        <div wire:loading wire:target="storyPhotos" class="mt-1 text-[10px] text-emerald-700">Mengunggah foto…</div>
                                        @if ($storyPhotos)
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                @foreach ($storyPhotos as $photo)
                                                    <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto" class="h-16 w-20 rounded-lg border border-slate-200 object-cover">
                                                @endforeach
                                            </div>
                                        @endif
                                        <x-input-error for="storyPhotos.*" />
                                    </div>

                                    <label class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
                                        <input type="checkbox" wire:model="storyForm.is_sensitive" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                        <span class="text-[10px] leading-relaxed text-slate-600">
                                            <span class="font-semibold text-slate-800">Tandai foto sebagai sensitif</span> (default aktif).
                                            Foto akan tampil blur dan memerlukan konfirmasi pengguna sebelum dilihat — melindungi martabat korban.
                                        </span>
                                    </label>
                                    <x-input-error for="storyForm.is_sensitive" />

                                    <button type="submit" class="bn-btn-rose w-full py-3" wire:loading.attr="disabled" wire:target="postStory">
                                        <span wire:loading.remove wire:target="postStory" class="inline-flex items-center gap-2">
                                            <x-icon name="megaphone" class="h-4 w-4" /> Publikasikan &amp; siarkan live
                                        </span>
                                        <span wire:loading wire:target="postStory">Menyiarkan…</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="bn-card p-5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Kronologi terakhir</h3>
                            <div class="mt-3 space-y-3">
                                @forelse ($stories as $story)
                                    <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3" wire:key="story-list-{{ $story->id }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-[11px] font-semibold leading-snug text-slate-800">{{ $story->title }}</p>
                                            @if ($story->is_sensitive)
                                                <x-icon name="eye-off" class="h-3.5 w-3.5 shrink-0 text-amber-500" />
                                            @endif
                                        </div>
                                        <p class="mt-1 text-[9px] text-slate-400">{{ $story->post_location }} · {{ tanggal_waktu($story->incident_time) }}</p>
                                        <p class="mt-1 text-[9px] font-medium text-emerald-700">{{ $story->source_verification }}</p>
                                    </div>
                                @empty
                                    <p class="text-[10px] text-slate-400">Belum ada kronologi.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="rounded-2xl border border-amber-200 bg-amber-50/80 p-4">
                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide text-amber-800">
                                <x-icon name="alert-triangle" class="h-3.5 w-3.5" /> Etika visual
                            </p>
                            <p class="mt-1.5 text-[10px] leading-relaxed text-amber-900">
                                Hindari menampilkan wajah anak tanpa izin, korban meninggal, atau adegan yang eksploitatif. Fokus pada konteks bantuan dan martabat penyintas.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- =====================================================
                 IMPACT REPORTS
            ====================================================== --}}
            @if ($tab === 'impact')
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="bn-card p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h2 class="font-display text-lg font-extrabold text-slate-900">Laporan dampak agregat</h2>
                                    <p class="mt-0.5 text-[11px] text-slate-500">Data per posko. Angka hanya dihitung ke publik setelah diverifikasi moderator.</p>
                                </div>
                                <span class="hidden rounded-lg bg-sky-50 p-2 text-sky-700 sm:block"><x-icon name="clipboard-check" class="h-4 w-4" /></span>
                            </div>

                            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3.5">
                                <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide text-rose-800">
                                    <x-icon name="lock" class="h-3.5 w-3.5" /> Data minimization (UU PDP)
                                </p>
                                <p class="mt-1 text-[10px] leading-relaxed text-rose-900">
                                    Form ini <strong class="font-semibold">tidak memiliki kolom nama korban, NIK, atau alamat rumah</strong>. Jangan menuliskan identitas pribadi di kolom kebutuhan.
                                </p>
                            </div>

                            <form wire:submit="submitImpactReport" class="mt-4 space-y-4">
                                <div>
                                    <label for="report-campaign" class="bn-label">Kampanye</label>
                                    <select id="report-campaign" wire:model="reportForm.campaign_id" class="bn-input">
                                        <option value="">Pilih kampanye aktif…</option>
                                        @foreach ($activeCampaigns as $campaign)
                                            <option value="{{ $campaign->id }}">{{ $campaign->title }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error for="reportForm.campaign_id" />
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="report-post" class="bn-label">Nama posko / RS</label>
                                        <input id="report-post" type="text" wire:model="reportForm.post_name" class="bn-input" placeholder="Posko Induk Wamena Kota">
                                        <x-input-error for="reportForm.post_name" />
                                    </div>
                                    <div>
                                        <label for="report-source" class="bn-label">Sumber otoritatif</label>
                                        <input id="report-source" type="text" wire:model="reportForm.reference_source" class="bn-input" placeholder="Data Puskesmas / Posko BPBD / PMI">
                                        <x-input-error for="reportForm.reference_source" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-3">
                                    <div>
                                        <label for="report-fatalities" class="bn-label">Korban jiwa</label>
                                        <input id="report-fatalities" type="number" min="0" wire:model="reportForm.fatalities_count" class="bn-input tabular-nums">
                                        <x-input-error for="reportForm.fatalities_count" />
                                    </div>
                                    <div>
                                        <label for="report-injured" class="bn-label">Luka-luka</label>
                                        <input id="report-injured" type="number" min="0" wire:model="reportForm.injured_count" class="bn-input tabular-nums">
                                        <x-input-error for="reportForm.injured_count" />
                                    </div>
                                    <div>
                                        <label for="report-displaced" class="bn-label">Pengungsi</label>
                                        <input id="report-displaced" type="number" min="0" wire:model="reportForm.displaced_count" class="bn-input tabular-nums">
                                        <x-input-error for="reportForm.displaced_count" />
                                    </div>
                                </div>

                                <div>
                                    <label for="report-needs" class="bn-label">Kebutuhan mendesak</label>
                                    <textarea id="report-needs" rows="3" wire:model="reportForm.urgent_needs" class="bn-input resize-y" placeholder="Tenda keluarga, air bersih, makanan siap saji, obat luka…"></textarea>
                                    <x-input-error for="reportForm.urgent_needs" />
                                </div>

                                <div>
                                    <label for="report-docs" class="bn-label">Dokumen rujukan <span class="font-normal normal-case text-slate-400">(wajib · JPG/PNG/PDF · maks. 5 MB)</span></label>
                                    <input id="report-docs" type="file" wire:model="reportDocuments" accept=".jpg,.jpeg,.png,.pdf" multiple
                                           class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-xs text-slate-500 file:mr-3 file:rounded-l-xl file:border-0 file:bg-sky-50 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-sky-700 hover:file:bg-sky-100">
                                    <div wire:loading wire:target="reportDocuments" class="mt-1 text-[10px] text-sky-700">Mengunggah dokumen…</div>
                                    @if ($reportDocuments)
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($reportDocuments as $document)
                                                @if (str_starts_with((string) $document->getMimeType(), 'image/'))
                                                    <img src="{{ $document->temporaryUrl() }}" alt="Pratinjau dokumen" class="h-16 w-20 rounded-lg border border-slate-200 object-cover">
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-[10px] font-medium text-slate-600">
                                                        <x-icon name="document" class="h-3.5 w-3.5" /> {{ $document->getClientOriginalName() }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                    <x-input-error for="reportDocuments.*" />
                                </div>

                                <button type="submit" class="bn-btn-emerald w-full py-3" wire:loading.attr="disabled" wire:target="submitImpactReport">
                                    <span wire:loading.remove wire:target="submitImpactReport" class="inline-flex items-center gap-2">
                                        <x-icon name="arrow-right" class="h-4 w-4" /> Kirim untuk verifikasi
                                    </span>
                                    <span wire:loading wire:target="submitImpactReport">Mengirim laporan…</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="bn-card p-5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Sumber yang diterima</h3>
                            <ul class="mt-3 space-y-2.5 text-[10px] leading-relaxed text-slate-600">
                                @foreach (['Posko BPBD kabupaten/kota', 'Puskesmas atau RSUD setempat', 'Palang Merah Indonesia (PMI)', 'Laporan camat/kepala desa', 'Dokumen resmi instansi berwenang'] as $source)
                                    <li class="flex items-start gap-2">
                                        <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> {{ $source }}
                                    </li>
                                @endforeach
                            </ul>
                            <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[9px] text-amber-800">
                                Pesan berantai / media sosial tanpa dokumen akan ditolak.
                            </div>
                        </div>

                        <div class="bn-card p-5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Status laporan terakhir</h3>
                            <div class="mt-3 space-y-3">
                                @forelse ($reports->take(4) as $report)
                                    <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3" wire:key="report-mini-{{ $report->id }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-[11px] font-semibold text-slate-800">{{ $report->post_name }}</p>
                                            <span class="bn-badge shrink-0 {{ $report->status_badge_class }}">{{ $report->status_label }}</span>
                                        </div>
                                        <p class="mt-1 text-[9px] tabular-nums text-slate-400">{{ angka($report->fatalities_count) }} jiwa · {{ angka($report->injured_count) }} luka · {{ angka($report->displaced_count) }} mengungsi</p>
                                    </div>
                                @empty
                                    <p class="text-[10px] text-slate-400">Belum ada laporan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bn-card mt-6 overflow-hidden">
                    <div class="border-b border-slate-100 px-5 py-3.5">
                        <h2 class="font-display text-base font-bold text-slate-900">Riwayat laporan dampak</h2>
                        <p class="text-[10px] text-slate-400">Hanya laporan berstatus terverifikasi yang dihitung ke statistik publik.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="bn-table">
                            <thead>
                                <tr>
                                    <th>Posko / sumber</th>
                                    <th>Dampak</th>
                                    <th>Dokumen</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reports as $report)
                                    <tr wire:key="report-row-{{ $report->id }}">
                                        <td>
                                            <p class="text-xs font-semibold text-slate-800">{{ $report->post_name }}</p>
                                            <p class="mt-0.5 text-[10px] text-slate-400">{{ $report->reference_source }}</p>
                                            <p class="mt-0.5 text-[9px] text-slate-400">{{ $report->campaign?->title }}</p>
                                        </td>
                                        <td class="text-[10px] tabular-nums">
                                            <span class="text-rose-600">{{ angka($report->fatalities_count) }}</span> /
                                            <span class="text-amber-600">{{ angka($report->injured_count) }}</span> /
                                            <span class="text-sky-700">{{ angka($report->displaced_count) }}</span>
                                        </td>
                                        <td>
                                            <span class="inline-flex items-center gap-1 text-[10px] text-slate-500">
                                                <x-icon name="document" class="h-3.5 w-3.5" /> {{ $report->getMedia('source_documents')->count() }} file
                                            </span>
                                        </td>
                                        <td>
                                            <span class="bn-badge {{ $report->status_badge_class }}">{{ $report->status_label }}</span>
                                            @if ($report->rejection_reason)
                                                <p class="mt-1 max-w-[220px] text-[9px] leading-relaxed text-rose-600">{{ $report->rejection_reason }}</p>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="py-8 text-center text-xs text-slate-400">Belum ada laporan dampak.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- =====================================================
                 DISBURSEMENTS
            ====================================================== --}}
            @if ($tab === 'disbursement')
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="bn-card p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h2 class="font-display text-lg font-extrabold text-slate-900">Ajukan pencairan dana</h2>
                                    <p class="mt-0.5 text-[11px] text-slate-500">Maksimal sebesar saldo tersedia dan wajib dilengkapi nota/bukti.</p>
                                </div>
                                <span class="hidden rounded-lg bg-amber-50 p-2 text-amber-700 sm:block"><x-icon name="banknote" class="h-4 w-4" /></span>
                            </div>

                            <form wire:submit="requestDisbursement" class="mt-5 space-y-4">
                                <div>
                                    <label for="disb-campaign" class="bn-label">Kampanye</label>
                                    <select id="disb-campaign" wire:model.live="disbursementForm.campaign_id" class="bn-input">
                                        <option value="">Pilih kampanye…</option>
                                        @foreach ($campaigns as $campaign)
                                            <option value="{{ $campaign->id }}">{{ $campaign->title }} — {{ $campaign->status_label }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error for="disbursementForm.campaign_id" />
                                    @if ($disbursementForm['campaign_id'])
                                        <p class="mt-1.5 text-[10px] text-slate-500">
                                            Saldo tersedia kampanye terpilih:
                                            <span class="font-bold tabular-nums text-emerald-700">{{ rupiah($disbursementBalance) }}</span>
                                        </p>
                                    @endif
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="disb-amount" class="bn-label">Nominal pencairan (Rp)</label>
                                        <input id="disb-amount" type="number" min="1000" step="1000" wire:model="disbursementForm.amount" class="bn-input tabular-nums" placeholder="50000000">
                                        <x-input-error for="disbursementForm.amount" />
                                    </div>
                                    <div>
                                        <label for="disb-purpose" class="bn-label">Tujuan penggunaan</label>
                                        <input id="disb-purpose" type="text" wire:model="disbursementForm.purpose" class="bn-input" placeholder="Logistik pangan & air bersih">
                                        <x-input-error for="disbursementForm.purpose" />
                                    </div>
                                </div>

                                <div>
                                    <label for="disb-description" class="bn-label">Rincian belanja &amp; penyaluran</label>
                                    <textarea id="disb-description" rows="3" wire:model="disbursementForm.description" class="bn-input resize-y" placeholder="Jelaskan rincian pembelian, volume, penerima manfaat, dan lokasi penyaluran…"></textarea>
                                    <x-input-error for="disbursementForm.description" />
                                </div>

                                <div>
                                    <label for="disb-proofs" class="bn-label">Nota / bukti penyaluran <span class="font-normal normal-case text-slate-400">(wajib · maks. 3 file)</span></label>
                                    <input id="disb-proofs" type="file" wire:model="disbursementProofs" accept=".jpg,.jpeg,.png,.pdf" multiple
                                           class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-xs text-slate-500 file:mr-3 file:rounded-l-xl file:border-0 file:bg-amber-50 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-amber-700 hover:file:bg-amber-100">
                                    <div wire:loading wire:target="disbursementProofs" class="mt-1 text-[10px] text-amber-700">Mengunggah bukti…</div>
                                    @if ($disbursementProofs)
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($disbursementProofs as $proof)
                                                @if (str_starts_with((string) $proof->getMimeType(), 'image/'))
                                                    <img src="{{ $proof->temporaryUrl() }}" alt="Pratinjau bukti" class="h-16 w-20 rounded-lg border border-slate-200 object-cover">
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-[10px] font-medium text-slate-600">
                                                        <x-icon name="document" class="h-3.5 w-3.5" /> {{ $proof->getClientOriginalName() }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                    <x-input-error for="disbursementProofs.*" />
                                </div>

                                <button type="submit" class="bn-btn-emerald w-full py-3" wire:loading.attr="disabled" wire:target="requestDisbursement">
                                    <span wire:loading.remove wire:target="requestDisbursement" class="inline-flex items-center gap-2">
                                        <x-icon name="arrow-right" class="h-4 w-4" /> Ajukan pencairan
                                    </span>
                                    <span wire:loading wire:target="requestDisbursement">Mengirim pengajuan…</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-emerald-800">Saldo tersedia (semua kampanye)</p>
                            <p class="mt-1 font-display text-2xl font-extrabold tabular-nums text-emerald-900">{{ rupiah($summary['available']) }}</p>
                            <p class="mt-1 text-[9px] leading-relaxed text-emerald-700">Dana terkumpul dikurangi pencairan yang disetujui &amp; disalurkan.</p>
                        </div>

                        <div class="bn-card p-5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Aturan pencairan</h3>
                            <ul class="mt-3 space-y-2.5 text-[10px] leading-relaxed text-slate-600">
                                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Maksimal sebesar saldo tersedia.</li>
                                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Wajib melampirkan nota &amp; foto penyaluran.</li>
                                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Disetujui moderator sebelum dapat disalurkan.</li>
                                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Audit trail otomatis tercatat di activity log.</li>
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-sky-200 bg-sky-50/80 p-4">
                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide text-sky-800">
                                <x-icon name="info" class="h-3.5 w-3.5" /> Transparansi publik
                            </p>
                            <p class="mt-1.5 text-[10px] leading-relaxed text-sky-900">
                                Rincian pencairan, status, dan bukti akan tampil di tab <strong class="font-semibold">Transparansi Dana</strong> pada halaman kampanye.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bn-card mt-6 overflow-hidden">
                    <div class="border-b border-slate-100 px-5 py-3.5">
                        <h2 class="font-display text-base font-bold text-slate-900">Riwayat pencairan</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="bn-table">
                            <thead>
                                <tr>
                                    <th>Tujuan</th>
                                    <th>Nominal</th>
                                    <th>Bukti</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($disbursements as $disbursement)
                                    <tr wire:key="disb-row-{{ $disbursement->id }}">
                                        <td>
                                            <p class="text-xs font-semibold text-slate-800">{{ $disbursement->purpose }}</p>
                                            <p class="mt-0.5 text-[9px] text-slate-400">{{ $disbursement->campaign?->title }}</p>
                                        </td>
                                        <td class="text-xs font-semibold tabular-nums text-slate-800">{{ rupiah($disbursement->amount) }}</td>
                                        <td class="text-[10px] text-slate-500">{{ $disbursement->proofs_count }} file</td>
                                        <td>
                                            <span class="bn-badge {{ $disbursement->status_badge_class }}">{{ $disbursement->status_label }}</span>
                                            @if ($disbursement->rejection_reason)
                                                <p class="mt-1 max-w-[200px] text-[9px] leading-relaxed text-rose-600">{{ $disbursement->rejection_reason }}</p>
                                            @endif
                                        </td>
                                        <td class="text-[10px] tabular-nums text-slate-500">{{ tanggal($disbursement->created_at) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada pencairan dana.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- =====================================================
                 ORGANIZATION
            ====================================================== --}}
            @if ($tab === 'organization')
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="bn-card p-5 sm:p-6">
                            <h2 class="font-display text-lg font-extrabold text-slate-900">Profil organisasi penggalang</h2>
                            <p class="mt-0.5 text-[11px] text-slate-500">Data ini diverifikasi admin sebelum kampanye dapat tayang (Permensos No. 8/2021 tentang PUB).</p>

                            <form wire:submit="saveOrganization" class="mt-5 space-y-4">
                                <div>
                                    <label for="org-name" class="bn-label">Nama lembaga / yayasan</label>
                                    <input id="org-name" type="text" wire:model="orgForm.organization_name" class="bn-input" placeholder="Yayasan Peduli Nusantara">
                                    <x-input-error for="orgForm.organization_name" />
                                </div>

                                <div>
                                    <label for="org-permit" class="bn-label">Nomor izin legal (akta / SK PUB)</label>
                                    <input id="org-permit" type="text" wire:model="orgForm.legal_permit_number" class="bn-input" placeholder="AHU-xxxxxxxx.AH.01.04.TAHUN 2024">
                                    <p class="mt-1 text-[9px] text-slate-400">Nomor ini ditampilkan pada halaman kampanye sebagai bukti legalitas.</p>
                                    <x-input-error for="orgForm.legal_permit_number" />
                                </div>

                                <div>
                                    <label for="org-phone" class="bn-label">Nomor telepon PIC <span class="font-normal normal-case text-slate-400">(dienkripsi)</span></label>
                                    <input id="org-phone" type="tel" wire:model="orgForm.phone" class="bn-input" placeholder="08xxxxxxxxxx">
                                    <p class="mt-1 flex items-center gap-1 text-[9px] text-slate-400">
                                        <x-icon name="lock" class="h-3 w-3" /> Disimpan dengan Laravel encrypted cast, tidak pernah ditampilkan publik.
                                    </p>
                                    <x-input-error for="orgForm.phone" />
                                </div>

                                @if ($user->is_verified_organization)
                                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-[10px] leading-relaxed text-amber-800">
                                        Mengubah nama lembaga atau nomor izin akan membatalkan status verifikasi dan menunggu peninjauan ulang admin.
                                    </div>
                                @endif

                                <button type="submit" class="bn-btn-emerald w-full py-3" wire:loading.attr="disabled" wire:target="saveOrganization">
                                    Simpan profil organisasi
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div @class([
                            'rounded-2xl border p-5',
                            'border-emerald-200 bg-emerald-50/70' => $user->is_verified_organization,
                            'border-amber-200 bg-amber-50/70' => ! $user->is_verified_organization,
                        ])>
                            <div class="flex items-start gap-3">
                                <span @class([
                                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm',
                                    'text-emerald-700' => $user->is_verified_organization,
                                    'text-amber-700' => ! $user->is_verified_organization,
                                ])>
                                    <x-icon :name="$user->is_verified_organization ? 'shield-check' : 'clock'" class="h-4 w-4" />
                                </span>
                                <div>
                                    <p @class([
                                        'text-xs font-bold',
                                        'text-emerald-900' => $user->is_verified_organization,
                                        'text-amber-900' => ! $user->is_verified_organization,
                                    ])>
                                        {{ $user->is_verified_organization ? 'Organisasi terverifikasi' : 'Menunggu verifikasi admin' }}
                                    </p>
                                    @if ($user->is_verified_organization)
                                        <p class="mt-1 text-[10px] leading-relaxed text-emerald-800">
                                            Diverifikasi pada {{ tanggal($user->organization_verified_at) }}. Anda dapat mengajukan kampanye dan posting kronologi.
                                        </p>
                                    @else
                                        <p class="mt-1 text-[10px] leading-relaxed text-amber-800">
                                            Admin akan memeriksa nama lembaga dan nomor izin. Anda tetap dapat menyiapkan draft kampanye.
                                        </p>
                                        @if ($user->verification_note)
                                            <p class="mt-1.5 rounded-lg border border-amber-200 bg-white/70 px-2.5 py-1.5 text-[9px] text-amber-800">{{ $user->verification_note }}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="bn-card p-5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Checklist legalitas PUB</h3>
                            <ul class="mt-3 space-y-2.5 text-[10px] leading-relaxed text-slate-600">
                                <li class="flex items-start gap-2"><x-icon name="check-circle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Nama lembaga sesuai akta.</li>
                                <li class="flex items-start gap-2"><x-icon name="check-circle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Nomor izin/akta yang dapat ditelusuri.</li>
                                <li class="flex items-start gap-2"><x-icon name="check-circle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> PIC dapat dihubungi saat verifikasi.</li>
                                <li class="flex items-start gap-2"><x-icon name="check-circle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Rekening/penyaluran dana dapat diaudit.</li>
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide text-slate-600">
                                <x-icon name="lock" class="h-3.5 w-3.5" /> Perlindungan data
                            </p>
                            <p class="mt-1.5 text-[10px] leading-relaxed text-slate-500">
                                Nomor telepon disimpan terenkripsi AES-256 melalui APP_KEY. Audit trail mencatat perubahan profil organisasi.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
