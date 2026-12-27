<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $query = Obat::query();

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kemasan', 'like', "%{$search}%");
            });
        }

        $obats = $query->orderBy('nama_obat')->paginate(15)->withQueryString();

        return view('admin.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => [
                'required',
                'string',
                'max:255',
                Rule::unique('obat', 'nama_obat')->where(
                    fn ($q) => $q->where('kemasan', $request->kemasan)
                ),
            ],
            'kemasan' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
        ]);

        Obat::create([
            'nama_obat' => trim($validated['nama_obat']),
            'kemasan' => trim($validated['kemasan']),
            'harga' => (int) $validated['harga'],
        ]);

        return redirect()
            ->route('admin.obat.index')
            ->with('message', 'Data Obat berhasil dibuat.')
            ->with('type', 'success');
    }

    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);

        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, string $id)
    {
        $obat = Obat::findOrFail($id);

        $validated = $request->validate([
            'nama_obat' => [
                'required',
                'string',
                'max:255',
                Rule::unique('obat', 'nama_obat')
                    ->ignore($obat->id)
                    ->where(fn ($q) => $q->where('kemasan', $request->kemasan)),
            ],
            'kemasan' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
        ]);

        $obat->update([
            'nama_obat' => trim($validated['nama_obat']),
            'kemasan' => trim($validated['kemasan']),
            'harga' => (int) $validated['harga'],
        ]);

        return redirect()
            ->route('admin.obat.index')
            ->with('message', 'Data Obat berhasil diperbarui.')
            ->with('type', 'success');
    }

    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);

        if (method_exists($obat, 'detailPeriksas') && $obat->detailPeriksas()->exists()) {
            return redirect()
                ->route('admin.obat.index')
                ->with('message', 'Obat tidak bisa dihapus karena sudah dipakai pada riwayat pemeriksaan.')
                ->with('type', 'error');
        }

        try {
            $obat->delete();
        } catch (QueryException) {
            return redirect()
                ->route('admin.obat.index')
                ->with('message', 'Obat tidak bisa dihapus karena masih berelasi dengan data lain.')
                ->with('type', 'error');
        }

        return redirect()
            ->route('admin.obat.index')
            ->with('message', 'Data Obat berhasil dihapus.')
            ->with('type', 'success');
    }
}
