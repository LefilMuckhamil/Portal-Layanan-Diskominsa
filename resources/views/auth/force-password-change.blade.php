@extends('layouts.user')

@section('title', 'Ganti Kata Sandi')
@section('max_width', 'max-w-2xl')

@section('content')
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="max-w-xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-[#071E3D]">Ganti Kata Sandi</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Demi keamanan, kata sandi sementara wajib diganti sebelum Anda melanjutkan.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-700" role="alert">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="force-password-change-form" method="POST" action="{{ route('password.change.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Sementara</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-600 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-600 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                    <p class="mt-1.5 text-xs text-slate-500">Minimal 8 karakter, dengan huruf besar, huruf kecil, dan angka.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700">Ulangi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-600 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                </div>
            </form>

            <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50 sm:w-auto">
                        Keluar
                    </button>
                </form>
                <button type="submit" form="force-password-change-form" class="rounded-xl bg-[#071E3D] px-5 py-3 text-sm font-bold text-white hover:bg-[#1F4287]">
                    Simpan Kata Sandi Baru
                </button>
            </div>
        </div>
    </section>
@endsection
