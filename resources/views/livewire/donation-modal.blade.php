<div class="flex max-h-[88vh] flex-col">
    @if ($completed)
        {{-- Success state --}}
        <div class="p-6 text-center sm:p-8">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                <x-icon name="check-circle" class="h-8 w-8" />
            </div>
            <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-700">Pembayaran Tersimulasi</p>
            <h2 class="mt-1 font-display text-xl font-extrabold text-slate-900">Donasi berhasil dicatat</h2>
            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                Terima kasih, {{ $completed['display_name'] }}. Dana telah masuk ke progress kampanye dan langsung tampil di halaman ini.
            </p>

            <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50/80 p-4 text-left">
                <div class="flex items-baseline justify-between gap-3 border-b border-slate-200 pb-3">
                    <span class="text-[11px] text-slate-500">Nominal donasi</span>
                    <span class="font-display text-lg font-extrabold tabular-nums text-slate-900">{{ rupiah($completed['amount']) }}</span>
                </div>
                <dl class="mt-3 space-y-2 text-[11px]">
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Kode referensi</dt>
                        <dd class="font-mono font-semibold tabular-nums text-slate-800">{{ $completed['reference'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Metode</dt>
                        <dd class="font-semibold text-slate-800">{{ $completed['method'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Kampanye</dt>
                        <dd class="line-clamp-1 max-w-[230px] text-right font-semibold text-slate-800">{{ $completed['campaign'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-left text-[10px] leading-relaxed text-amber-800">
                <strong class="font-semibold">Mode Sandbox:</strong> tidak ada transaksi finansial nyata. Pada produksi, status akan diperbarui melalui webhook payment gateway resmi.
            </div>

            <button type="button" wire:click="close" class="bn-btn-emerald mt-5 w-full">
                Selesai &amp; lihat dampak
                <x-icon name="arrow-right" class="h-4 w-4" />
            </button>
        </div>
    @else
        {{-- Donation form --}}
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-6 py-5">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <x-icon name="heart" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="font-display text-lg font-extrabold text-slate-900">Donasi Sekarang</h2>
                    <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">Pembayaran instan tersimulasi · data pribadi dienkripsi</p>
                </div>
            </div>
            <button type="button" wire:click="close" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup modal donasi">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        <div class="bn-scrollbar flex-1 overflow-y-auto px-6 py-5">
            <div class="mb-4 flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50/70 px-3 py-2.5">
                <x-icon name="shield-check" class="h-4 w-4 shrink-0 text-emerald-600" />
                <p class="text-[10px] leading-relaxed text-emerald-800">
                    <span class="font-semibold">{{ $campaign->user?->organization_name }}</span> — organisasi terverifikasi.
                    Dana dicairkan hanya dengan bukti nota &amp; persetujuan moderator.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                    <p class="flex items-center gap-2 text-[11px] font-bold text-rose-800">
                        <x-icon name="alert-triangle" class="h-4 w-4" /> Periksa kembali data donasi
                    </p>
                    <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-[10px] leading-relaxed text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form wire:submit="donate" class="space-y-5">
                {{-- Amount --}}
                <div>
                    <label for="donation-amount" class="bn-label">Nominal donasi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-xs font-bold text-slate-400">Rp</span>
                        <input id="donation-amount" type="number" inputmode="numeric" min="{{ $minimumDonation }}" step="1000"
                               wire:model.live.debounce.500ms="amount"
                               class="bn-input pl-10 text-lg font-bold tabular-nums text-slate-900">
                    </div>
                    <x-input-error for="amount" />
                    <p class="mt-1.5 text-[10px] text-slate-400">Minimum {{ rupiah($minimumDonation) }}.</p>

                    <div class="mt-2.5 grid grid-cols-3 gap-1.5">
                        @foreach ($quickAmounts as $quick)
                            <button type="button" wire:click="selectAmount({{ (int) $quick }})"
                                    @class([
                                        'rounded-lg border px-2 py-2 text-[11px] font-semibold tabular-nums transition',
                                        'border-rose-300 bg-rose-50 text-rose-700' => (float) $amount === (float) $quick,
                                        'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50' => (float) $amount !== (float) $quick,
                                    ])>
                                {{ rupiah_compact($quick) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Identity --}}
                <div class="space-y-3">
                    <div>
                        <label for="donor-name" class="bn-label">Nama donatur</label>
                        <input id="donor-name" type="text" wire:model.blur="donorName" @disabled($isAnonymous)
                               class="bn-input disabled:bg-slate-50"
                               placeholder="{{ $isAnonymous ? 'Ditampilkan sebagai Hamba Allah' : 'Nama asli atau nama lembaga' }}">
                        <x-input-error for="donorName" />
                    </div>

                    <div>
                        <label for="donor-phone" class="bn-label">Nomor telepon <span class="font-normal normal-case text-slate-400">(opsional · dienkripsi)</span></label>
                        <input id="donor-phone" type="tel" wire:model.blur="donorPhone" class="bn-input" placeholder="08xxxxxxxxxx">
                        <x-input-error for="donorPhone" />
                    </div>

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 transition hover:border-slate-300"
                           @if ((float) $amount > $anonymousLimit) title="Donasi anonim dibatasi maksimal {{ rupiah($anonymousLimit) }}" @endif>
                        <input type="checkbox" wire:model.live="isAnonymous"
                               @disabled((float) $amount > $anonymousLimit)
                               class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 disabled:cursor-not-allowed">
                        <span class="text-[11px] leading-relaxed text-slate-600">
                            <span class="font-semibold text-slate-800">Donasi sebagai anonim</span><br>
                            Dibatasi maksimal <span class="font-semibold tabular-nums text-slate-800">{{ rupiah($anonymousLimit) }}</span>.
                            @if ((float) $amount > $anonymousLimit)
                                <span class="mt-1 block font-medium text-rose-600">Opsi anonim dinonaktifkan untuk nominal ini. Nama asli donatur wajib diisi.</span>
                            @else
                                Nama akan ditampilkan sebagai “Hamba Allah”.
                            @endif
                        </span>
                    </label>
                    <x-input-error for="isAnonymous" />
                </div>

                {{-- Payment method --}}
                <div>
                    <span class="bn-label">Metode pembayaran</span>
                    <div class="grid gap-1.5">
                        @foreach ($paymentMethods as $key => $method)
                            <button type="button" wire:click="$set('paymentMethod', '{{ $key }}')"
                                    @class([
                                        'flex items-center justify-between gap-3 rounded-xl border px-3.5 py-2.5 text-left transition',
                                        'border-emerald-300 bg-emerald-50/70 ring-1 ring-emerald-200' => $paymentMethod === $key,
                                        'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50' => $paymentMethod !== $key,
                                    ])>
                                <span class="flex items-center gap-2.5">
                                    <span @class([
                                        'flex h-8 w-8 items-center justify-center rounded-lg',
                                        'bg-emerald-100 text-emerald-700' => $paymentMethod === $key,
                                        'bg-slate-100 text-slate-500' => $paymentMethod !== $key,
                                    ])>
                                        <x-icon :name="$key === 'QRIS' ? 'wallet' : 'banknote'" class="h-4 w-4" />
                                    </span>
                                    <span>
                                        <span class="block text-xs font-semibold text-slate-800">{{ $method['label'] }}</span>
                                        <span class="block text-[10px] text-slate-400">{{ $method['note'] }}</span>
                                    </span>
                                </span>
                                <span @class([
                                    'flex h-4 w-4 items-center justify-center rounded-full border',
                                    'border-emerald-600 bg-emerald-600 text-white' => $paymentMethod === $key,
                                    'border-slate-300 bg-white' => $paymentMethod !== $key,
                                ])>
                                    @if ($paymentMethod === $key)
                                        <x-icon name="check" class="h-2.5 w-2.5" />
                                    @endif
                                </span>
                            </button>
                        @endforeach
                    </div>
                    <x-input-error for="paymentMethod" />
                </div>

                {{-- Message --}}
                <div>
                    <label for="donation-message" class="bn-label">Pesan &amp; doa <span class="font-normal normal-case text-slate-400">(opsional)</span></label>
                    <textarea id="donation-message" rows="2" maxlength="280" wire:model.blur="message"
                              class="bn-input resize-none" placeholder="Tulis doa atau dukungan singkat…"></textarea>
                    <x-input-error for="message" />
                </div>

                <label class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                    <input type="checkbox" wire:model="agree" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>
                        Saya menyetujui data saya diproses sesuai <strong class="font-semibold text-slate-700">UU PDP No. 27/2022</strong>. Nomor telepon disimpan terenkripsi dan tidak pernah ditampilkan publik.
                    </span>
                </label>
                <x-input-error for="agree" />

                <button type="submit" class="bn-btn-rose w-full py-3" wire:loading.attr="disabled" wire:target="donate">
                    <span wire:loading.remove wire:target="donate" class="inline-flex items-center gap-2">
                        <x-icon name="lock" class="h-4 w-4" /> Bayar Instan (Sandbox)
                    </span>
                    <span wire:loading wire:target="donate" class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        Memproses transaksi…
                    </span>
                </button>

                <p class="text-center text-[9px] leading-relaxed text-slate-400">
                    Simulasi pembayaran untuk demonstrasi. Pada implementasi produksi, gunakan payment gateway berizin BI/OJK dan verifikasi webhook bertanda tangan.
                </p>
            </form>
        </div>
    @endif
</div>
