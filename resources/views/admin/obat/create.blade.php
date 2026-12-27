@extends('components.layouts.app')

@section('content')
<div class="p-6">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.obat.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition">
            ← Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Tambah Data Obat</h2>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 max-w-xl">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.obat.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Obat</label>
                <input type="text"
                       name="nama_obat"
                       value="{{ old('nama_obat') }}"
                       maxlength="255"
                       placeholder="Contoh: Paracetamol"
                       class="w-full border @error('nama_obat') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                @error('nama_obat')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Kemasan</label>
                <input type="text"
                       name="kemasan"
                       value="{{ old('kemasan') }}"
                       maxlength="100"
                       placeholder="Contoh: Tablet / Strip / Botol"
                       class="w-full border @error('kemasan') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                @error('kemasan')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Harga</label>
                <input type="number"
                       name="harga"
                       value="{{ old('harga') }}"
                       min="0"
                       step="1"
                       placeholder="Contoh: 15000"
                       class="w-full border @error('harga') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                @error('harga')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.obat.index') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition">
                    Simpan Obat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
