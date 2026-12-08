<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'BantuNusantara — Platform Crowdfunding & Live Crisis Humanitarian Tracker' }}</title>
    <meta name="description" content="BantuNusantara adalah platform tanggap darurat kemanusiaan dengan penggalangan dana transparan, live tracker terverifikasi, dan perlindungan data pribadi sesuai UU PDP.">
    <meta name="theme-color" content="#047857">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="flex min-h-screen flex-col overflow-x-hidden bg-slate-50 font-sans text-slate-700">

{{-- Academic & Legal Disclaimer Banner (wajib) --}}
<div class="border-b border-slate-800 bg-slate-950">
    <div class="mx-auto flex max-w-7xl items-center justify-center gap-2 px-4 py-1.5 text-center">
        <x-icon name="lock" class="h-3.5 w-3.5 shrink-0 text-emerald-400" />
        <p class="text-[10px] leading-4 text-slate-300 sm:text-[11px]">
            {{ config('bantunusantara.legal_disclaimer') }}
        </p>
    </div>
</div>

<header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="group flex items-center gap-2.5" aria-label="BantuNusantara — Beranda">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white shadow-sm transition group-hover:from-emerald-500 group-hover:to-teal-600">
                <x-icon name="heart" class="h-5 w-5" />
            </span>
            <span class="leading-tight">
                <span class="block whitespace-nowrap font-display text-[15px] font-extrabold tracking-tight text-slate-900">BantuNusantara</span>
                <span class="block whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.12em] text-slate-400">Humanitarian Crisis Platform</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-[13px] font-medium transition {{ request()->routeIs('home') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Beranda</a>
            <a href="{{ route('home') }}#kampanye" class="whitespace-nowrap rounded-lg px-3 py-2 text-[13px] font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Kampanye Darurat</a>
            <a href="{{ route('home') }}#kepercayaan" class="whitespace-nowrap rounded-lg px-3 py-2 text-[13px] font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Kepatuhan & Verifikasi</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-[13px] font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Ruang Moderator</a>
                @elseif (auth()->user()->isVolunteer())
                    <a href="{{ route('volunteer.dashboard') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-[13px] font-medium transition {{ request()->routeIs('volunteer.dashboard') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Dashboard</a>
                @endif
            @endauth
        </nav>

        <div class="flex items-center gap-2">
            {{-- Live WebSocket badge --}}
            <div x-data="{ state: window.__bnWsState || 'connecting' }"
                 x-init="window.addEventListener('bn-ws-state', event => state = event.detail.state)"
                 class="hidden shrink-0 items-center gap-2 whitespace-nowrap rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-600 shadow-sm md:flex"
                 title="Status koneksi WebSocket Laravel Reverb">
                <span class="relative flex h-2 w-2">
                    <span x-show="state === 'connected'" class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full"
                          :class="state === 'connected' ? 'bg-emerald-500' : (['connecting', 'initialized', 'reconnecting'].includes(state) ? 'bg-amber-400' : 'bg-slate-400')"></span>
                </span>
                <span x-text="state === 'connected' ? 'Live Connected' : (['connecting', 'initialized', 'reconnecting'].includes(state) ? 'Menghubungkan' : 'Offline')">Live Connected</span>
            </div>

            @auth


                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-full border border-slate-200 bg-white p-1 pr-2.5 shadow-sm transition hover:border-slate-300" aria-label="Menu akun">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 text-[10px] font-bold text-white">{{ auth()->user()->initials }}</span>
                        <span class="hidden max-w-[100px] truncate text-xs font-semibold text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                        <x-icon name="chevron-down" class="h-3.5 w-3.5 text-slate-400" />
                    </button>

                    <div x-show="open" x-cloak @click.outside="open = false" x-transition
                         class="absolute right-0 z-50 mt-2 w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                        <div class="border-b border-slate-100 bg-slate-50/70 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                            <span class="mt-2 inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-emerald-700">
                                {{ auth()->user()->getRoleNames()->first() ?? 'pengguna' }}
                            </span>
                        </div>
                        <div class="p-1.5">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                    <x-icon name="shield-check" class="h-4 w-4 text-emerald-600" /> Panel Moderator
                                </a>
                            @endif
                            @if (auth()->user()->isVolunteer())
                                <a href="{{ route('volunteer.dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                    <x-icon name="home" class="h-4 w-4 text-emerald-600" /> Dashboard Relawan
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-medium text-rose-600 hover:bg-rose-50">
                                    <x-icon name="logout" class="h-4 w-4" /> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-xl px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 sm:block">Masuk</a>
                <a href="{{ route('register') }}" class="hidden items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 sm:inline-flex">
                    <x-icon name="heart" class="h-4 w-4" /> Daftar Relawan
                </a>
            @endauth

            <button type="button" @click="mobileOpen = !mobileOpen" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
        </div>
    </div>

    {{-- Mobile navigation --}}
    <div x-show="mobileOpen" x-cloak @click.outside="mobileOpen = false" class="border-t border-slate-200 bg-white lg:hidden">
        <div class="space-y-1 px-4 py-3">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="{{ route('home') }}#kampanye" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Kampanye Darurat</a>
            <a href="{{ route('home') }}#kepercayaan" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Kepatuhan & Verifikasi</a>
            @guest
                <div class="grid grid-cols-2 gap-2 pt-2">
                    <a href="{{ route('login') }}" class="bn-btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="bn-btn-emerald">Daftar</a>
                </div>
            @endguest
        </div>
    </div>
</header>

<main class="flex-1">
    {{ $slot }}
</main>

<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white">
                        <x-icon name="heart" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="font-display text-sm font-extrabold text-slate-900">BantuNusantara</p>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Humanitarian Crisis Platform</p>
                    </div>
                </div>
                <p class="mt-4 text-xs leading-relaxed text-slate-500">
                    Platform crowdfunding & live crisis humanitarian tracker. Menghubungkan relawan terverifikasi, donatur, dan publik melalui data lapangan yang dapat diaudit.
                </p>
                <div class="mt-4 flex flex-wrap gap-1.5">
                    <span class="bn-badge bg-emerald-50 text-emerald-700 border-emerald-200">PUB</span>
                    <span class="bn-badge bg-sky-50 text-sky-700 border-sky-200">UU PDP</span>
                    <span class="bn-badge bg-amber-50 text-amber-800 border-amber-200">UU ITE</span>
                </div>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400">Platform</h3>
                <ul class="mt-4 space-y-2.5 text-xs text-slate-600">
                    <li><a href="{{ route('home') }}#kampanye" class="hover:text-emerald-700">Kampanye Darurat</a></li>
                    <li><a href="{{ route('home') }}#kepercayaan" class="hover:text-emerald-700">Cara Verifikasi</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-emerald-700">Menjadi Relawan</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-emerald-700">Masuk Dashboard</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400">Kepatuhan Hukum</h3>
                <ul class="mt-4 space-y-2.5 text-xs text-slate-600">
                    <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Permensos No. 8/2021 (PUB)</li>
                    <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> UU PDP No. 27/2022</li>
                    <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> UU ITE — anti-hoaks</li>
                    <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Etika visual & martabat korban</li>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400">Transparansi Data</h3>
                <ul class="mt-4 space-y-2.5 text-xs text-slate-600">
                    <li class="flex items-start gap-2"><x-icon name="lock" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Enkripsi kolom data pribadi</li>
                    <li class="flex items-start gap-2"><x-icon name="document" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Dokumen rujukan wajib</li>
                    <li class="flex items-start gap-2"><x-icon name="chart" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Audit trail aktivitas moderator</li>
                    <li class="flex items-start gap-2"><x-icon name="eye-off" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" /> Data korban hanya agregat</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-slate-100 pt-6">
            <p class="text-center text-[11px] leading-relaxed text-slate-400">
                {{ config('bantunusantara.legal_disclaimer') }}
            </p>
            <p class="mt-2 text-center text-[11px] text-slate-400">
                &copy; {{ now()->year }} BantuNusantara. Dibangun dengan Laravel 12, Livewire 3, Tailwind CSS, dan Laravel Reverb.
            </p>
        </div>
    </div>
</footer>

{{-- Global toast stack --}}
<div x-data="{
        toasts: [],
        push(detail) {
            const data = typeof detail === 'string' ? { message: detail } : (detail || {});
            const id = Date.now() + Math.random();
            this.toasts.push({
                id,
                message: data.message || 'Pembaruan diterima.',
                type: data.type || 'success',
            });
            setTimeout(() => this.remove(id), 6500);
        },
        remove(id) {
            this.toasts = this.toasts.filter(toast => toast.id !== id);
        }
    }"
     @bn-toast.window="push($event.detail)"
     class="pointer-events-none fixed inset-x-0 top-20 z-[90] flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6"
     aria-live="polite">
    <template x-for="toast in toasts" :key="toast.id">
        <div class="bn-toast-in pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-xl">
            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full"
                  :class="toast.type === 'error' ? 'bg-rose-500' : (toast.type === 'info' ? 'bg-sky-500' : 'bg-emerald-500')"></span>
            <p class="flex-1 text-[13px] font-medium leading-relaxed text-slate-700" x-text="toast.message"></p>
            <button type="button" @click="remove(toast.id)" class="rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup notifikasi">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
    </template>
</div>

@stack('scripts')
@livewireScripts
</body>
</html>
