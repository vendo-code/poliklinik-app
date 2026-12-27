@extends('components.layouts.app')

@section('title', 'Pasien Dashboard')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Dashboard Pasien
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Halo Selamat Datang, {{ auth()->user()->nama ?? auth()->user()->name ?? 'Pasien' }}
        </p>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-slate-200 p-6">
        <h3 class="font-bold text-slate-800 text-lg">Selamat Datang di Poliklinik</h3>
        <p class="text-slate-500 text-sm mt-1">
            Silakan gunakan menu <span class="font-semibold text-slate-700">Pendaftaran Periksa</span> di sebelah kiri untuk mendaftar jadwal pemeriksaan.
        </p>
    </div>
@endsection
