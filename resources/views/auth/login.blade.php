@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="mb-8">
        <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Portal Relawan & Moderator</span>
        <h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-slate-900">Masuk ke dashboard</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Kelola kampanye, publikasikan kronologi lapangan, dan ajukan pencairan dana dengan jejak audit yang jelas.
        </p>
    </div>

    @if (app()->environment('local'))
        <div class="mb-6 rounded-xl border border-sky-200 bg-sky-50/70 p-4">
            <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wide text-sky-800">
                <x-icon name="info" class="h-4 w-4" /> Akun demo lokal
            </p>
            <div class="mt-2.5 space-y-1.5 text-[11px] leading-relaxed text-sky-900">
                <p><span class="font-semibold">Admin:</span> admin@bantunusantara.id / password</p>
                <p><span class="font-semibold">Relawan:</span> yohana@bantunusantara.id / password</p>
                <p><span class="font-semibold">Relawan (belum terverifikasi):</span> agus@bantunusantara.id / password</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="bn-label">Alamat email</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="mail" class="h-4 w-4" />
                </span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="bn-input pl-10" placeholder="nama@organisasi.id">
            </div>
            <x-input-error for="email" />
        </div>

        <div>
            <label for="password" class="bn-label">Kata sandi</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="lock" class="h-4 w-4" />
                </span>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="bn-input pl-10" placeholder="••••••••">
            </div>
            <x-input-error for="password" />
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Ingat saya
            </label>
            <span class="text-[11px] text-slate-400">Sesi diamankan dengan enkripsi</span>
        </div>

        <button type="submit" class="bn-btn-emerald w-full py-3">
            Masuk ke Dashboard
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <div class="mt-7 border-t border-slate-200 pt-6 text-center text-xs text-slate-500">
        Belum memiliki akun relawan?
        <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Daftar sekarang</a>
    </div>

    <p class="mt-6 text-center text-[10px] leading-relaxed text-slate-400">
        Dengan masuk, Anda menyetujui pemrosesan data sesuai UU PDP No. 27/2022. Aktivitas moderator dicatat dalam audit trail.
    </p>
@endsection
