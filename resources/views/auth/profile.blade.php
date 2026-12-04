@extends('layouts.app')

@section('title', 'Pengaturan Akun Pengurus')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8 py-2 sm:py-4">

    <!-- HEADER HALAMAN -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-800 text-xs font-bold mb-2">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>Menu 2.8 &bull; Keamanan & Profil Pengurus</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Pengaturan Akun Pengurus
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola informasi identitas, hak akses login, dan proteksi kata sandi akun pengurus RT 005.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl border border-slate-200 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>

    <!-- GRID UTAMA PROFIL & KEAMANAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- KARTU RINGKASAN PENGURUS (KIRI) -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-6 flex flex-col items-center text-center">
            <div class="w-24 h-24 rounded-3xl bg-blue-700 text-white flex items-center justify-center font-extrabold text-3xl shadow-md border-4 border-blue-100">
                <i data-lucide="user-check" class="w-12 h-12"></i>
            </div>
            
            <div class="space-y-1">
                <h2 class="text-lg font-black text-slate-900 leading-tight">
                    {{ $user->name ?? 'Pengurus RT 005' }}
                </h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                    {{ $user->jabatan ?? 'Ketua RT 005' }}
                </span>
                <p class="text-xs text-slate-400 font-medium pt-1">
                    Role: <strong class="text-slate-600 uppercase">{{ $user->role ?? 'admin' }}</strong>
                </p>
            </div>

            <div class="w-full pt-4 border-t border-slate-100 space-y-3 text-left text-xs">
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-400">ID User:</span>
                    <span class="font-bold text-slate-700 font-mono">USR-00{{ $user->id ?? 1 }}</span>
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-400">Status Akun:</span>
                    <span class="inline-flex items-center gap-1 font-bold text-emerald-600">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Aktif
                    </span>
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-400">Tingkat Akses:</span>
                    <span class="font-bold text-slate-800">Penuh (Admin RT)</span>
                </div>
            </div>
        </div>

        <!-- FORM DETAIL IDENTITAS & KATA SANDI (KANAN) -->
        <div class="md:col-span-2 space-y-6">

            <!-- KARTU INFORMASI IDENTITAS -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-7 shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="badge-info" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-sm sm:text-base">Informasi Akun Pengurus</h3>
                        <p class="text-xs text-slate-400">Data akun yang tercatat pada basis data sistem (Tabel 2.1 Users)</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Lengkap Pengurus</label>
                        <input type="text" value="{{ $user->name ?? 'Hartono' }}" readonly 
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 font-medium">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Alamat Email Login</label>
                        <input type="email" value="{{ $user->email ?? 'ketua@rt005.com' }}" readonly 
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 font-medium">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jabatan Kepengurusan</label>
                        <input type="text" value="{{ $user->jabatan ?? 'Ketua RT 005' }}" readonly 
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 font-medium">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                        <input type="text" value="{{ $user->phone ?? '081234567890' }}" readonly 
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 font-medium">
                    </div>
                </div>
            </div>

            <!-- KARTU KEAMANAN & SANDI -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-7 shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="key-round" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-sm sm:text-base">Keamanan &amp; Kata Sandi</h3>
                        <p class="text-xs text-slate-400">Proteksi login terenkripsi menggunakan algoritma Bcrypt (Hash)</p>
                    </div>
                </div>

                <div class="space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                        <input type="password" value="••••••••••••" readonly 
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-500 font-medium">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Kata Sandi Baru</label>
                            <input type="password" placeholder="Masukkan kata sandi baru" 
                                   class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:ring-2 focus:ring-blue-500 font-medium">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                            <input type="password" placeholder="Ulangi kata sandi baru" 
                                   class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-800 focus:ring-2 focus:ring-blue-500 font-medium">
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <button type="button" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-xs transition-colors flex items-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Simpan Perubahan Akun</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
