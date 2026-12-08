<div>
    {{-- Header --}}
    <section class="relative overflow-hidden border-b border-slate-200 bg-slate-950">
        <div class="absolute inset-0 bn-hero-grid opacity-25"></div>
        <div class="pointer-events-none absolute -right-24 top-0 h-72 w-72 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-500/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-300">
                        <x-icon name="shield-check" class="h-3.5 w-3.5" /> Moderator · Legal Compliance Desk
                    </div>
                    <h1 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Ruang Moderator</h1>
                    <p class="mt-1.5 max-w-2xl text-sm text-slate-400">
                        Verifikasi legalitas, laporan dampak, dan pencairan dana. Setiap aksi tercatat pada audit trail dan disiarkan ke channel real-time terkait.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-[10px] font-semibold text-slate-300">
                        <x-icon name="clipboard-check" class="h-3.5 w-3.5 text-emerald-400" /> Activity log aktif
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-[10px] font-semibold text-slate-300">
                        <x-icon name="user" class="h-3.5 w-3.5 text-emerald-400" /> {{ auth()->user()->name }}
                    </span>
                </div>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['label' => 'Legalitas organisasi', 'count' => $queues['organizations'], 'icon' => 'building', 'tab' => 'organizations', 'tone' => 'text-amber-300'],
                    ['label' => 'Kampanye menunggu', 'count' => $queues['campaigns'], 'icon' => 'flag', 'tab' => 'campaigns', 'tone' => 'text-sky-300'],
                    ['label' => 'Laporan dampak', 'count' => $queues['reports'], 'icon' => 'document', 'tab' => 'reports', 'tone' => 'text-rose-300'],
                    ['label' => 'Pencairan dana', 'count' => $queues['disbursements'], 'icon' => 'banknote', 'tab' => 'disbursements', 'tone' => 'text-emerald-300'],
                ] as $queue)
                    <button type="button" wire:click="setTab('{{ $queue['tab'] }}')"
                            class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3 text-left backdrop-blur transition hover:bg-white/[0.08]">
                        <span class="flex items-center gap-2.5">
                            <x-icon :name="$queue['icon']" class="h-4 w-4 {{ $queue['tone'] }}" />
                            <span class="text-[11px] font-medium text-slate-300">{{ $queue['label'] }}</span>
                        </span>
                        <span class="font-display text-lg font-extrabold tabular-nums text-white">{{ angka($queue['count']) }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4">
                <p class="flex items-center gap-2 text-[11px] font-bold text-rose-800">
                    <x-icon name="alert-triangle" class="h-4 w-4" /> Aksi tidak dapat diproses
                </p>
                <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-[10px] leading-relaxed text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabs --}}
        <div class="bn-scrollbar flex gap-1 overflow-x-auto rounded-xl border border-slate-200 bg-slate-100/80 p-1.5">
            @foreach ([
                'organizations' => ['label' => 'Verifikasi Organisasi', 'icon' => 'building', 'count' => $queues['organizations']],
                'campaigns' => ['label' => 'Verifikasi Kampanye', 'icon' => 'flag', 'count' => $queues['campaigns']],
                'reports' => ['label' => 'Laporan Dampak', 'icon' => 'document', 'count' => $queues['reports']],
                'disbursements' => ['label' => 'Pencairan Dana', 'icon' => 'banknote', 'count' => $queues['disbursements']],
                'audit' => ['label' => 'Audit Log', 'icon' => 'clipboard-check', 'count' => null],
            ] as $key => $meta)
                <button type="button" wire:click="setTab('{{ $key }}')"
                        @class(['bn-tab shrink-0', 'bn-tab-active' => $tab === $key])>
                    <x-icon :name="$meta['icon']" class="h-4 w-4" />
                    {{ $meta['label'] }}
                    @if ($meta['count'] !== null)
                        <span @class([
                            'rounded-full px-1.5 py-0.5 text-[9px] font-bold tabular-nums',
                            'bg-rose-100 text-rose-700' => $meta['count'] > 0 && $key === 'reports',
                            'bg-amber-100 text-amber-800' => $meta['count'] > 0 && $key !== 'reports',
                            'bg-slate-100 text-slate-400' => $meta['count'] === 0,
                        ])>{{ $meta['count'] }}</span>
                    @endif
                </button>
            @endforeach
        </div>

        <div class="mt-6">
            {{-- =====================================================
                 ORGANIZATIONS
            ====================================================== --}}
            @if ($tab === 'organizations')
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-slate-900">Antrean legalitas organisasi</h2>
                        <p class="text-[11px] text-slate-500">Verifikasi nama lembaga dan nomor izin sebelum kampanye dapat tayang (Permensos 8/2021).</p>
                    </div>
                    <span class="bn-badge border-amber-200 bg-amber-50 text-amber-800">
                        <x-icon name="clock" class="h-3 w-3" /> {{ $queues['organizations'] }} menunggu
                    </span>
                </div>

                <div class="grid gap-4 lg:grid-cols-2">
                    @forelse ($organizations as $organization)
                        <div class="bn-card p-5" wire:key="org-{{ $organization->id }}">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-xs font-bold text-white">{{ $organization->initials }}</span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $organization->organization_name }}</p>
                                        <p class="text-[10px] text-slate-500">{{ $organization->name }} · PIC</p>
                                        <p class="text-[10px] text-slate-400">{{ $organization->email }}</p>
                                    </div>
                                </div>
                                <span class="bn-badge border-amber-200 bg-amber-50 text-amber-800">Menunggu</span>
                            </div>

                            <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3">
                                <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Nomor izin / akta</p>
                                <p class="mt-0.5 font-mono text-[11px] font-semibold text-slate-700">{{ $organization->legal_permit_number ?: 'Belum diisi' }}</p>
                                <p class="mt-2 text-[9px] text-slate-400">Terdaftar {{ tanggal($organization->created_at) }}</p>
                                @if ($organization->verification_note)
                                    <p class="mt-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2 py-1 text-[9px] text-amber-800">{{ $organization->verification_note }}</p>
                                @endif
                            </div>

                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" wire:click="approveOrganization({{ $organization->id }})"
                                        wire:loading.attr="disabled" wire:target="approveOrganization({{ $organization->id }})"
                                        class="bn-btn-emerald flex-1 text-xs">
                                    <x-icon name="check" class="h-3.5 w-3.5" /> Verifikasi legalitas
                                </button>
                                <button type="button" wire:click="openReject('organization', {{ $organization->id }})" class="bn-btn-outline text-xs">
                                    <x-icon name="x" class="h-3.5 w-3.5" /> Tolak
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                <x-icon name="check-circle" class="h-6 w-6" />
                            </span>
                            <h3 class="mt-3 font-display text-sm font-bold text-slate-900">Tidak ada antrean legalitas</h3>
                            <p class="mt-1 text-xs text-slate-400">Semua organisasi relawan sudah diverifikasi atau belum mengajukan.</p>
                        </div>
                    @endforelse
                </div>
            @endif

            {{-- =====================================================
                 CAMPAIGNS
            ====================================================== --}}
            @if ($tab === 'campaigns')
                <div class="mb-4">
                    <h2 class="font-display text-lg font-extrabold text-slate-900">Antrean verifikasi kampanye</h2>
                    <p class="text-[11px] text-slate-500">Kampanye hanya dapat tayang jika organisasi penggalang terverifikasi.</p>
                </div>

                <div class="space-y-4">
                    @forelse ($pendingCampaigns as $campaign)
                        <div class="bn-card overflow-hidden" wire:key="pending-campaign-{{ $campaign->id }}">
                            <div class="grid gap-4 p-5 md:grid-cols-[180px_1fr]">
                                <div class="h-32 overflow-hidden rounded-xl bg-slate-100 md:h-full">
                                    @if ($campaign->cover_url)
                                        <img src="{{ $campaign->cover_url }}" alt="" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full items-center justify-center text-slate-300"><x-icon name="photo" class="h-8 w-8" /></div>
                                    @endif
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="bn-badge {{ $campaign->status_badge_class }}">{{ $campaign->status_label }}</span>
                                        <span class="bn-badge border-slate-200 bg-slate-50 text-slate-500">{{ $campaign->category_label }}</span>
                                        @if (! $campaign->user?->is_verified_organization)
                                            <span class="bn-badge border-rose-200 bg-rose-50 text-rose-700"><x-icon name="alert-triangle" class="h-3 w-3" /> Organisasi belum terverifikasi</span>
                                        @endif
                                    </div>
                                    <h3 class="mt-2 font-display text-base font-bold text-slate-900">{{ $campaign->title }}</h3>
                                    <p class="mt-1 text-[11px] text-slate-500">{{ $campaign->location_name }} · target {{ rupiah($campaign->target_amount) }} · berakhir {{ tanggal($campaign->expired_at) }}</p>
                                    <div class="mt-2 rounded-lg border border-slate-100 bg-slate-50/70 p-2.5">
                                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Penggalang</p>
                                        <p class="text-[10px] text-slate-700">{{ $campaign->user?->organization_name }} — <span class="font-mono">{{ $campaign->user?->legal_permit_number }}</span></p>
                                    </div>
                                    <p class="mt-2 line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $campaign->description }}</p>

                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @if ($campaign->user?->is_verified_organization)
                                            <button type="button" wire:click="approveCampaign({{ $campaign->id }})" class="bn-btn-emerald text-xs">
                                                <x-icon name="check" class="h-3.5 w-3.5" /> Setujui
                                            </button>
                                            <button type="button" wire:click="approveCampaignUrgent({{ $campaign->id }})" class="bn-btn-rose text-xs">
                                                <x-icon name="alert-triangle" class="h-3.5 w-3.5" /> Setujui sebagai Darurat
                                            </button>
                                        @else
                                            <button type="button" disabled class="bn-btn bg-slate-100 text-xs text-slate-400">
                                                <x-icon name="lock" class="h-3.5 w-3.5" /> Verifikasi organisasi dulu
                                            </button>
                                        @endif
                                        <button type="button" wire:click="openReject('campaign', {{ $campaign->id }})" class="bn-btn-outline text-xs">
                                            <x-icon name="x" class="h-3.5 w-3.5" /> Tolak
                                        </button>
                                        <a href="{{ route('campaigns.show', $campaign) }}" target="_blank" class="bn-btn-ghost text-xs">
                                            <x-icon name="external" class="h-3.5 w-3.5" /> Pratinjau
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                            <x-icon name="check-circle" class="mx-auto h-8 w-8 text-emerald-500" />
                            <h3 class="mt-3 font-display text-sm font-bold text-slate-900">Antrean kampanye kosong</h3>
                            <p class="mt-1 text-xs text-slate-400">Tidak ada kampanye baru yang menunggu persetujuan.</p>
                        </div>
                    @endforelse
                </div>

                <div class="bn-card mt-6 overflow-hidden">
                    <div class="border-b border-slate-100 px-5 py-3.5">
                        <h2 class="font-display text-base font-bold text-slate-900">Kampanye tayang</h2>
                        <p class="text-[10px] text-slate-400">Tandai darurat atau tutup kampanye jika situasi berubah.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="bn-table">
                            <thead><tr><th>Kampanye</th><th>Status</th><th>Dana</th><th class="text-right">Tindakan</th></tr></thead>
                            <tbody>
                                @forelse ($liveCampaigns as $campaign)
                                    <tr wire:key="live-campaign-{{ $campaign->id }}">
                                        <td>
                                            <p class="text-xs font-semibold text-slate-800">{{ $campaign->title }}</p>
                                            <p class="text-[9px] text-slate-400">{{ $campaign->user?->organization_name }}</p>
                                        </td>
                                        <td><span class="bn-badge {{ $campaign->status_badge_class }}">{{ $campaign->status_label }}</span></td>
                                        <td class="text-xs tabular-nums text-slate-600">{{ rupiah_compact($campaign->collected_amount) }}</td>
                                        <td class="text-right">
                                            <div class="inline-flex flex-wrap justify-end gap-1.5">
                                                @if ($campaign->status !== 'urgent')
                                                    <button type="button" wire:click="markCampaignUrgent({{ $campaign->id }})" class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-[9px] font-bold text-rose-700 hover:bg-rose-100">Jadikan darurat</button>
                                                @endif
                                                <button type="button" wire:click="closeCampaign({{ $campaign->id }})" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[9px] font-bold text-slate-600 hover:bg-slate-50">Tutup</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="py-8 text-center text-xs text-slate-400">Belum ada kampanye tayang.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- =====================================================
                 IMPACT REPORTS
            ====================================================== --}}
            @if ($tab === 'reports')
                <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-slate-900">Antrean verifikasi laporan dampak</h2>
                        <p class="text-[11px] text-slate-500">Wajib memeriksa sumber otoritatif &amp; dokumen rujukan sebelum menyetujui (UU ITE).</p>
                    </div>
                    <span class="bn-badge border-sky-200 bg-sky-50 text-sky-700">
                        <x-icon name="lock" class="h-3 w-3" /> Data agregat · tanpa identitas
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse ($reports as $report)
                        <div class="bn-card overflow-hidden" wire:key="report-{{ $report->id }}">
                            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/60 px-5 py-3.5">
                                <div>
                                    <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">{{ $report->campaign?->title }}</p>
                                    <h3 class="mt-0.5 font-display text-base font-bold text-slate-900">{{ $report->post_name }}</h3>
                                    <p class="mt-0.5 text-[10px] text-slate-500">Dilaporkan {{ $report->reporter?->name }} ({{ $report->reporter?->organization_label }}) · {{ waktu_relatif($report->created_at) }}</p>
                                </div>
                                <span class="bn-badge {{ $report->status_badge_class }}">{{ $report->status_label }}</span>
                            </div>

                            <div class="grid gap-4 p-5 lg:grid-cols-[1fr_300px]">
                                <div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div class="rounded-xl border border-rose-100 bg-rose-50/60 p-3">
                                            <p class="text-[9px] font-bold uppercase tracking-wide text-rose-700">Korban jiwa</p>
                                            <p class="font-display text-lg font-extrabold tabular-nums text-rose-800">{{ angka($report->fatalities_count) }}</p>
                                        </div>
                                        <div class="rounded-xl border border-amber-100 bg-amber-50/60 p-3">
                                            <p class="text-[9px] font-bold uppercase tracking-wide text-amber-700">Luka-luka</p>
                                            <p class="font-display text-lg font-extrabold tabular-nums text-amber-800">{{ angka($report->injured_count) }}</p>
                                        </div>
                                        <div class="rounded-xl border border-sky-100 bg-sky-50/60 p-3">
                                            <p class="text-[9px] font-bold uppercase tracking-wide text-sky-700">Pengungsi</p>
                                            <p class="font-display text-lg font-extrabold tabular-nums text-sky-800">{{ angka($report->displaced_count) }}</p>
                                        </div>
                                    </div>

                                    <div class="mt-3 space-y-2 text-[11px]">
                                        <p><span class="font-semibold text-slate-500">Sumber:</span> <span class="font-semibold text-emerald-700">{{ $report->reference_source }}</span></p>
                                        <p><span class="font-semibold text-slate-500">Kebutuhan:</span> {{ $report->urgent_needs }}</p>
                                    </div>

                                    <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                                        <p class="mb-1.5 flex items-center gap-1 text-[9px] font-bold uppercase tracking-wide text-slate-500">
                                            <x-icon name="document" class="h-3 w-3" /> Dokumen rujukan ({{ $report->getMedia('source_documents')->count() }})
                                        </p>
                                        @if ($report->getMedia('source_documents')->isEmpty())
                                            <p class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-2 text-[10px] font-semibold text-rose-700">
                                                Tidak ada dokumen. Tombol verifikasi dinonaktifkan sampai dokumen diunggah.
                                            </p>
                                        @else
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($report->getMedia('source_documents') as $document)
                                                    <a href="{{ $document->getUrl() }}" target="_blank" rel="noopener"
                                                       class="group flex items-center gap-2 rounded-lg border border-slate-200 bg-white p-1.5 pr-2.5 transition hover:border-emerald-300">
                                                        @if (str_starts_with((string) $document->mime_type, 'image/'))
                                                            <img src="{{ $document->getUrl() }}" alt="Dokumen rujukan" class="h-10 w-14 rounded object-cover">
                                                        @else
                                                            <span class="flex h-10 w-14 items-center justify-center rounded bg-slate-100 text-slate-500"><x-icon name="document" class="h-4 w-4" /></span>
                                                        @endif
                                                        <span class="text-[9px] font-semibold text-slate-600">Lihat dokumen <span class="text-emerald-600">↗</span></span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                                    <div>
                                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Keputusan moderator</p>
                                        <p class="mt-1 text-[10px] leading-relaxed text-slate-500">
                                            Setujui hanya jika sumber dan dokumen konsisten. Angka akan langsung dihitung ke statistik publik serta disiarkan ke channel real-time.
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <button type="button" wire:click="verifyReport({{ $report->id }})"
                                                @disabled($report->getMedia('source_documents')->isEmpty())
                                                class="bn-btn-emerald w-full text-xs disabled:opacity-40">
                                            <x-icon name="check" class="h-3.5 w-3.5" /> Verifikasi laporan
                                        </button>
                                        <button type="button" wire:click="openReject('report', {{ $report->id }})" class="bn-btn-outline w-full text-xs">
                                            <x-icon name="x" class="h-3.5 w-3.5" /> Tolak dengan alasan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                            <x-icon name="check-circle" class="mx-auto h-8 w-8 text-emerald-500" />
                            <h3 class="mt-3 font-display text-sm font-bold text-slate-900">Antrean laporan bersih</h3>
                            <p class="mt-1 text-xs text-slate-400">Semua laporan dampak sudah diverifikasi atau ditolak.</p>
                        </div>
                    @endforelse
                </div>
            @endif

            {{-- =====================================================
                 DISBURSEMENTS
            ====================================================== --}}
            @if ($tab === 'disbursements')
                <div class="mb-4">
                    <h2 class="font-display text-lg font-extrabold text-slate-900">Persetujuan pencairan dana</h2>
                    <p class="text-[11px] text-slate-500">Pastikan nominal tidak melebihi saldo tersedia dan bukti nota telah dilampirkan.</p>
                </div>

                <div class="space-y-4">
                    @forelse ($disbursements as $disbursement)
                        <div class="bn-card p-5" wire:key="disb-{{ $disbursement->id }}">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                        <x-icon name="banknote" class="h-5 w-5" />
                                    </span>
                                    <div>
                                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">{{ $disbursement->campaign?->title }}</p>
                                        <h3 class="mt-0.5 font-display text-base font-bold text-slate-900">{{ $disbursement->purpose }}</h3>
                                        <p class="mt-0.5 text-[10px] text-slate-500">
                                            Diajukan {{ $disbursement->requester?->name }} · {{ tanggal($disbursement->created_at) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-display text-lg font-extrabold tabular-nums text-slate-900">{{ rupiah($disbursement->amount) }}</p>
                                    <span class="bn-badge mt-1 {{ $disbursement->status_badge_class }}">{{ $disbursement->status_label }}</span>
                                </div>
                            </div>

                            <p class="mt-3 text-[11px] leading-relaxed text-slate-500">{{ $disbursement->description }}</p>

                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3">
                                    <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Saldo kampanye saat ini</p>
                                    <p class="mt-0.5 text-xs font-semibold tabular-nums text-slate-800">{{ rupiah($disbursement->campaign?->availableBalance() ?? 0) }}</p>
                                </div>
                                <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3">
                                    <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Bukti penyaluran ({{ $disbursement->proofs_count }})</p>
                                    <div class="mt-1 flex flex-wrap gap-1.5">
                                        @foreach ($disbursement->getMedia('disbursement_proofs') as $proof)
                                            <a href="{{ $proof->getUrl() }}" target="_blank" rel="noopener" class="flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[9px] font-semibold text-slate-600 hover:border-emerald-300">
                                                @if (str_starts_with((string) $proof->mime_type, 'image/'))
                                                    <img src="{{ $proof->getUrl() }}" alt="" class="h-6 w-8 rounded object-cover">
                                                @else
                                                    <x-icon name="document" class="h-3 w-3" />
                                                @endif
                                                Lihat
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @if ($disbursement->rejection_reason)
                                <p class="mt-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[10px] text-rose-800">{{ $disbursement->rejection_reason }}</p>
                            @endif

                            <div class="mt-3 flex flex-wrap gap-2">
                                @if ($disbursement->status === 'requested')
                                    <button type="button" wire:click="approveDisbursement({{ $disbursement->id }})" class="bn-btn-emerald text-xs">
                                        <x-icon name="check" class="h-3.5 w-3.5" /> Setujui pencairan
                                    </button>
                                @endif
                                @if ($disbursement->status === 'approved')
                                    <button type="button" wire:click="markDisbursed({{ $disbursement->id }})"
                                            @disabled(! $disbursement->hasMedia('disbursement_proofs'))
                                            class="bn-btn-emerald text-xs disabled:opacity-40">
                                        <x-icon name="truck" class="h-3.5 w-3.5" /> Tandai sudah disalurkan
                                    </button>
                                @endif
                                <button type="button" wire:click="openReject('disbursement', {{ $disbursement->id }})" class="bn-btn-outline text-xs">
                                    <x-icon name="x" class="h-3.5 w-3.5" /> Tolak
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                            <x-icon name="check-circle" class="mx-auto h-8 w-8 text-emerald-500" />
                            <h3 class="mt-3 font-display text-sm font-bold text-slate-900">Tidak ada antrean pencairan</h3>
                            <p class="mt-1 text-xs text-slate-400">Semua pengajuan sudah diproses.</p>
                        </div>
                    @endforelse
                </div>
            @endif

            {{-- =====================================================
                 AUDIT LOG
            ====================================================== --}}
            @if ($tab === 'audit')
                <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-slate-900">Audit log aktivitas</h2>
                        <p class="text-[11px] text-slate-500">spatie/laravel-activitylog — bukti kepatuhan verifikasi &amp; pencairan dana.</p>
                    </div>
                    <span class="bn-badge border-emerald-200 bg-emerald-50 text-emerald-700">
                        <x-icon name="lock" class="h-3 w-3" /> Immutable log
                    </span>
                </div>

                <div class="bn-card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="bn-table">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Event</th>
                                    <th>Aktivitas</th>
                                    <th>Aktor &amp; objek</th>
                                    <th>Properti</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($activities as $activity)
                                    <tr wire:key="activity-{{ $activity->id }}">
                                        <td class="whitespace-nowrap text-[10px] tabular-nums text-slate-500">
                                            {{ $activity->created_at?->locale('id')->translatedFormat('d M Y') }}<br>
                                            <span class="text-[9px] text-slate-400">{{ $activity->created_at?->format('H:i') }} WITA</span>
                                        </td>
                                        <td>
                                            @php
                                                $eventTone = match (true) {
                                                    str_contains((string) $activity->event, 'reject') => 'border-rose-200 bg-rose-50 text-rose-700',
                                                    str_contains((string) $activity->event, 'verified') || str_contains((string) $activity->event, 'completed') => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                                    default => 'border-slate-200 bg-slate-50 text-slate-600',
                                                };
                                            @endphp
                                            <span class="bn-badge {{ $eventTone }}">{{ $activity->event ?: 'updated' }}</span>
                                        </td>
                                        <td>
                                            <p class="text-[11px] font-medium text-slate-700">{{ $activity->description }}</p>
                                        </td>
                                        <td>
                                            <p class="text-[10px] font-semibold text-slate-700">{{ $activity->causer?->name ?? 'Sistem' }}</p>
                                            <p class="text-[9px] text-slate-400">
                                                {{ $activity->subject_type ? class_basename($activity->subject_type) : '—' }}
                                                @if ($activity->subject_id) #{{ $activity->subject_id }} @endif
                                            </p>
                                        </td>
                                        <td>
                                            <p class="max-w-[260px] text-[9px] leading-relaxed text-slate-400">
                                                {{ collect($activity->properties->toArray())->map(fn ($value, $key) => $key.': '.\Illuminate\Support\Str::limit(is_scalar($value) ? (string) $value : json_encode($value), 60))->take(3)->implode(' · ') ?: '—' }}
                                            </p>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada aktivitas tercatat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Reject modal --}}
    @if ($rejectType !== null)
        @php
            $rejectLabels = [
                'organization' => 'Tolak legalitas organisasi',
                'campaign' => 'Tolak kampanye',
                'report' => 'Tolak laporan dampak',
                'disbursement' => 'Tolak pencairan dana',
            ];
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true"
             x-data="{
                 init() { document.body.style.overflow = 'hidden'; },
                 destroy() { document.body.style.overflow = ''; }
             }">
            <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" wire:click="cancelReject"></div>
            <div class="relative z-10 w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div class="flex items-start gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                            <x-icon name="x-circle" class="h-4 w-4" />
                        </span>
                        <div>
                            <h2 class="font-display text-base font-bold text-slate-900">{{ $rejectLabels[$rejectType] ?? 'Tolak' }}</h2>
                            <p class="text-[10px] text-slate-400">Alasan akan dicatat pada audit trail.</p>
                        </div>
                    </div>
                    <button type="button" wire:click="cancelReject" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100" aria-label="Tutup">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>
                <div class="p-5">
                    <label for="reject-reason" class="bn-label">Alasan penolakan</label>
                    <textarea id="reject-reason" rows="4" wire:model="rejectReason" class="bn-input resize-none" placeholder="Jelaskan alasan yang jelas dan dapat dipertanggungjawabkan…"></textarea>
                    <x-input-error for="rejectReason" />
                    <p class="mt-2 text-[9px] leading-relaxed text-slate-400">
                        Relawan akan melihat alasan ini pada dashboard. Gunakan bahasa yang objektif dan profesional.
                    </p>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-3.5">
                    <button type="button" wire:click="cancelReject" class="bn-btn-outline text-xs">Batal</button>
                    <button type="button" wire:click="confirmReject" class="bn-btn-rose text-xs" wire:loading.attr="disabled">
                        <x-icon name="x" class="h-3.5 w-3.5" /> Konfirmasi penolakan
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
