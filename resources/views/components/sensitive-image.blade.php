@props(['url', 'alt' => 'Dokumentasi lapangan', 'sensitive' => true])

@if ($sensitive)
    <div x-data="{ revealed: false }" class="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-900">
        <img src="{{ $url }}" alt="{{ $alt }}" loading="lazy"
             class="h-48 w-full scale-110 object-cover blur-2xl sm:h-56"
             x-show="!revealed">

        <div x-show="!revealed" class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-slate-950/30 p-4 text-center backdrop-blur-xl">
            <span class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white">
                <x-icon name="eye-off" class="h-4 w-4" />
            </span>
            <p class="text-[11px] font-semibold text-white">Konten sensitif</p>
            <p class="max-w-[230px] text-[9px] leading-relaxed text-white/70">
                Foto lapangan dapat menampilkan kondisi yang tidak nyaman. Ditampilkan secara tersamar untuk menjaga martabat korban.
            </p>
            <button type="button" @click="revealed = true"
                    class="mt-1 inline-flex items-center gap-1.5 rounded-lg bg-white px-3 py-1.5 text-[10px] font-bold text-slate-800 shadow-sm transition hover:bg-slate-100">
                <x-icon name="eye" class="h-3.5 w-3.5" /> Saya mengerti, tampilkan
            </button>
        </div>

        <div x-show="revealed" x-cloak>
            <img src="{{ $url }}" alt="{{ $alt }}" loading="lazy" class="h-48 w-full object-cover sm:h-56">
            <div class="flex items-center justify-between gap-3 border-t border-slate-200 bg-white px-3 py-2">
                <span class="inline-flex items-center gap-1 text-[9px] font-semibold text-slate-500">
                    <x-icon name="eye" class="h-3 w-3" /> Ditampilkan atas konfirmasi Anda
                </span>
                <button type="button" @click="revealed = false" class="text-[9px] font-bold text-slate-500 underline-offset-2 hover:text-slate-800 hover:underline">
                    Samarkan lagi
                </button>
            </div>
        </div>
    </div>
@else
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
        <img src="{{ $url }}" alt="{{ $alt }}" loading="lazy" class="h-48 w-full object-cover sm:h-56">
    </div>
@endif
