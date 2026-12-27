@extends('components.layouts.app')

@section('title', 'Profil & Ganti Password')

@section('content')
    @php
        $user = $user ?? auth()->user();
    @endphp

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Informasi akun dan pengaturan password.
        </p>
    </div>

    <div class="space-y-5 max-w-2xl">
        {{-- Kartu 1: Informasi Akun --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body space-y-2">
                <h3 class="text-lg font-semibold text-slate-800 mb-1">Informasi Akun</h3>
                <p class="text-sm text-slate-700">
                    <span class="font-semibold text-slate-800">Nama:</span>
                    {{ $user->nama ?? $user->name ?? '-' }}
                </p>
                <p class="text-sm text-slate-700">
                    <span class="font-semibold text-slate-800">Email:</span>
                    {{ $user->email ?? '-' }}
                </p>
                <p class="text-sm text-slate-700">
                    <span class="font-semibold text-slate-800">Role:</span>
                    {{ ucfirst($user->role ?? '-') }}
                </p>
            </div>
        </div>

        {{-- Kartu 2: Ganti Password --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body">
                <h3 class="text-lg font-semibold text-slate-800 mb-3">Ganti Password</h3>

                @if(session('success') || session('status'))
                    <div class="alert alert-success mb-4 rounded-xl">
                        <span>{{ session('success') ?? session('status') }}</span>
                    </div>
                @endif

                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="label">
                            <span class="label-text font-medium">Password Lama</span>
                        </label>
                        <input
                            type="password"
                            name="current_password"
                            class="input input-bordered w-full @error('current_password') input-error @enderror"
                        >
                        @error('current_password')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="label">
                            <span class="label-text font-medium">Password Baru</span>
                        </label>
                        <input
                            type="password"
                            name="password"
                            class="input input-bordered w-full @error('password') input-error @enderror"
                        >
                        @error('password')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="label">
                            <span class="label-text font-medium">Konfirmasi Password Baru</span>
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="input input-bordered w-full @error('password_confirmation') input-error @enderror"
                        >
                        @error('password_confirmation')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn btn-primary rounded-xl">
                            Simpan Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
