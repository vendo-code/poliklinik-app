@extends('components.layouts.app')

@section('content')
@php
    $flashType = session('type', 'success');
    $alertClass = $flashType === 'error'
        ? 'bg-red-100 border-red-400 text-red-700'
        : 'bg-green-100 border-green-400 text-green-700';
    $isPaginator = method_exists($obats, 'firstItem');
@endphp

<div class="p-6">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Obat</h2>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.export.obat.excel') }}"
                class="bg-emerald-600 text-white px-3.5 py-2 rounded-lg text-sm font-semibold hover:bg-emerald-700 transition">
                Export Excel
            </a>
            <a href="{{ route('admin.export.obat.pdf') }}"
                class="bg-rose-600 text-white px-3.5 py-2 rounded-lg text-sm font-semibold hover:bg-rose-700 transition">
                Export PDF
            </a>
            <a href="{{ route('admin.obat.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                + Tambah Obat
            </a>
        </div>
    </div>

    @if(session('message'))
        <div class="{{ $alertClass }} border px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md overflow-hidden p-6">
        <form method="GET" action="{{ route('admin.obat.index') }}" class="flex flex-wrap items-center gap-2 mb-4">
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari nama obat atau kemasan..."
                   class="w-full sm:w-72 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                    class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-900 transition">
                Cari
            </button>
            @if(request()->filled('q'))
                <a href="{{ route('admin.obat.index') }}"
                   class="border border-gray-300 text-gray-700 px-3 py-2 rounded-lg text-sm hover:bg-gray-50 transition">
                    Reset
                </a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-200 text-left">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="border border-gray-200 p-3 text-center">No</th>
                        <th class="border border-gray-200 p-3">Nama Obat</th>
                        <th class="border border-gray-200 p-3">Kemasan</th>
                        <th class="border border-gray-200 p-3">Harga</th>
                        <th class="border border-gray-200 p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obats as $index => $obat)
                    <tr>
                        <td class="border border-gray-200 p-3 text-center">
                            {{ $isPaginator ? ($obats->firstItem() + $index) : ($index + 1) }}
                        </td>
                        <td class="border border-gray-200 p-3">{{ $obat->nama_obat }}</td>
                        <td class="border border-gray-200 p-3">{{ $obat->kemasan }}</td>
                        <td class="border border-gray-200 p-3">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                        <td class="border border-gray-200 p-3 text-center">
                            <a href="{{ route('admin.obat.edit', $obat->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded text-sm font-medium hover:bg-yellow-600 mr-2">
                                Edit
                            </a>

                            <form action="{{ route('admin.obat.destroy', $obat->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm font-medium hover:bg-red-600">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-500">
                            {{ request()->filled('q') ? 'Data obat tidak ditemukan.' : 'Belum ada data obat.' }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($isPaginator && $obats->hasPages())
            <div class="mt-4">
                {{ $obats->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
