<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — BantuNusantara</title>
    <meta name="description" content="Masuk atau daftar sebagai relawan BantuNusantara untuk mengajukan kampanye kemanusiaan dan melaporkan data dampak secara bertanggung jawab.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-700">
<div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">

    {{-- Brand & compliance panel --}}
    <aside class="relative hidden overflow-hidden bg-slate-950 p-12 lg:flex lg:flex-col lg:justify-between">
        <div class="absolute inset-0 bn-hero-grid opacity-40"></div>
        <div class="absolute -right-24 top-1/4 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-rose-500/10 blur-3xl"></div>

        <div class="relative">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-950/40">
                    <x-icon name="heart" class="h-6 w-6" />
                </span>
                <span>
                    <span class="block font-display text-lg font-extrabold tracking-tight text-white">BantuNusantara</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Humanitarian Crisis Platform</span>
                </span>
            </a>
        </div>

        <div class="relative max-w-md">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[11px] font-semibold text-emerald-300">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                </span>
                LIVE TRACKER TERVERIFIKASI
            </div>
            <h1 class="mt-6 font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-white">
                Data lapangan yang <span class="text-emerald-400">dapat diaudit.</span> Bantuan yang tepat sasaran.
            </h1>
            <p class="mt-5 text-sm leading-relaxed text-slate-300">
                Setiap relawan, laporan dampak, dan pencairan dana melewati verifikasi berlapis. Kami merancang sistem ini agar patuh terhadap regulasi PUB, UU PDP, dan UU ITE sejak baris kode pertama.
            </p>

            <ul class="mt-8 space-y-3.5">
                @foreach ([
                    ['icon' => 'shield-check', 'text' => 'Legalitas organisasi diverifikasi admin sebelum kampanye tayang'],
                    ['icon' => 'lock', 'text' => 'Nomor telepon terenkripsi; data korban hanya angka agregat'],
                    ['icon' => 'document', 'text' => 'Setiap laporan dampak wajib memiliki dokumen rujukan otoritatif'],
                    ['icon' => 'eye-off', 'text' => 'Foto lapangan sensitif disamarkan untuk melindungi martabat korban'],
                ] as $item)
                    <li class="flex items-start gap-3 text-xs text-slate-300">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-emerald-400">
                            <x-icon :name="$item['icon']" class="h-3.5 w-3.5" />
                        </span>
                        {{ $item['text'] }}
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="relative text-[10px] leading-relaxed text-slate-500">
            {{ config('bantunusantara.legal_disclaimer') }}
        </p>
    </aside>

    {{-- Form panel --}}
    <main class="flex min-h-screen flex-col">
        <div class="flex items-center justify-between px-5 py-5 sm:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition hover:text-slate-900">
                <x-icon name="arrow-right" class="h-4 w-4 rotate-180" /> Kembali ke beranda
            </a>
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white lg:hidden">
                <x-icon name="heart" class="h-5 w-5" />
            </div>
        </div>

        <div class="flex flex-1 items-center justify-center px-5 py-8 sm:px-8">
            <div class="w-full max-w-md">
                @if (session('status'))
                    <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0" />
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <div class="px-5 py-4 text-center text-[10px] leading-relaxed text-slate-400 sm:px-8">
            Platform Tanggap Darurat Kemanusiaan — Dilengkapi Sistem Verifikasi Otoritatif & Enkripsi Data Pribadi (UU PDP & Regulasi PUB)
        </div>
    </main>
</div>
@livewireScripts
</body>
</html>
