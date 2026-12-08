@extends('layouts.auth')

@section('title', 'Daftar Relawan')

@section('content')
    <div class="mb-7">
        <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Registrasi Relawan</span>
        <h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-slate-900">Ajukan organisasi Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Kampanye hanya dapat tayang setelah legalitas organisasi diverifikasi admin sesuai Permensos No. 8/2021 tentang PUB.
        </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="bn-label">Nama lengkap PIC</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="bn-input" placeholder="Nama sesuai KTP">
                <x-input-error for="name" />
            </div>
            <div>
                <label for="phone" class="bn-label">Nomor telepon <span class="font-normal normal-case text-slate-400">(dienkripsi)</span></label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="bn-input" placeholder="08xxxxxxxxxx">
                <x-input-error for="phone" />
            </div>
        </div>

        <div>
            <label for="email" class="bn-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="bn-input" placeholder="nama@organisasi.id">
            <x-input-error for="email" />
        </div>

        <div>
            <label for="organization_name" class="bn-label">Nama lembaga / yayasan</label>
            <input id="organization_name" name="organization_name" type="text" value="{{ old('organization_name') }}" class="bn-input" placeholder="Contoh: Yayasan Peduli Nusantara">
            <x-input-error for="organization_name" />
        </div>

        <div>
            <label for="legal_permit_number" class="bn-label">Nomor izin legal (akta / SK PUB)</label>
            <input id="legal_permit_number" name="legal_permit_number" type="text" value="{{ old('legal_permit_number') }}" class="bn-input" placeholder="AHU-xxxxxxxx.AH.01.04.TAHUN 2024">
            <x-input-error for="legal_permit_number" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="bn-label">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="bn-input" placeholder="Minimal 8 karakter">
                <x-input-error for="password" />
            </div>
            <div>
                <label for="password_confirmation" class="bn-label">Konfirmasi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="bn-input" placeholder="Ulangi kata sandi">
            </div>
        </div>

        <label class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 text-[11px] leading-relaxed text-slate-600">
            <input type="checkbox" name="terms" value="1" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" {{ old('terms') ? 'checked' : '' }}>
            <span>
                Saya menyetujui pemrosesan data pribadi sesuai <strong class="font-semibold text-slate-800">UU PDP No. 27/2022</strong>, memahami kewajiban verifikasi legalitas organisasi, serta tidak akan menyebarkan data korban atau informasi yang belum terverifikasi.
            </span>
        </label>
        <x-input-error for="terms" />

        <button type="submit" class="bn-btn-emerald w-full py-3">
            Daftar sebagai Relawan
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Masuk di sini</a>
    </div>
@endsection
