@extends('components.layouts.app', ['title' => 'Dashboard Dokter'])

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-2">Halo, Selamat Datang Dokter</h1>
        <p class="text-slate-600 mb-6">Kelola jadwal periksa, pemeriksaan pasien, dan riwayat pasien melalui menu di sebelah kiri.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('dokter.jadwal-periksa.index') }}" class="block p-4 bg-white rounded-lg border border-slate-200 hover:border-blue-500">
                <div class="font-semibold text-slate-800">Jadwal Periksa</div>
                <div class="text-sm text-slate-500 mt-1">Atur hari dan jam praktik</div>
            </a>

            <a href="{{ route('dokter.periksa-pasien.index') }}" class="block p-4 bg-white rounded-lg border border-slate-200 hover:border-blue-500">
                <div class="font-semibold text-slate-800">Periksa Pasien</div>
                <div class="text-sm text-slate-500 mt-1">Input hasil pemeriksaan & obat</div>
            </a>

            <a href="{{ route('dokter.riwayat-pasien.index') }}" class="block p-4 bg-white rounded-lg border border-slate-200 hover:border-blue-500">
                <div class="font-semibold text-slate-800">Riwayat Pasien</div>
                <div class="text-sm text-slate-500 mt-1">Lihat rekam jejak pemeriksaan</div>
            </a>
        </div>
    </div>
@endsection
