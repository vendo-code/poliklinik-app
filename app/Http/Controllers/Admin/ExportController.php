<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class ExportController extends Controller
{
    public function dokterExcel()
    {
        $rows = User::with('poli')
            ->where('role', 'dokter')
            ->get()
            ->values()
            ->map(function ($u, $i) {
                return [
                    $i + 1,
                    $u->nama ?? $u->name ?? '-',
                    $u->email ?? '-',
                    $u->no_ktp ?? '-',
                    $u->poli->nama_poli ?? $u->poli->nama ?? '-',
                    $u->no_hp ?? '-',
                    $u->alamat ?? '-',
                ];
            });

        return $this->downloadCsv(
            $rows,
            ['No', 'Nama', 'Email', 'No KTP', 'Poli', 'No HP', 'Alamat'],
            'data-dokter.csv'
        );
    }

    public function dokterPdf()
    {
        $dokters = User::with('poli')->where('role', 'dokter')->get();

        return Pdf::loadView('admin.exports.dokter-pdf', compact('dokters'))
            ->setPaper('a4', 'landscape')
            ->download('data-dokter.pdf');
    }

    public function pasienExcel()
    {
        $rows = User::where('role', 'pasien')
            ->get()
            ->values()
            ->map(function ($u, $i) {
                return [
                    $i + 1,
                    $u->no_ktp ?? '-',
                    $u->nama ?? $u->name ?? '-',
                    $u->email ?? '-',
                    $u->no_hp ?? '-',
                    $u->alamat ?? '-',
                ];
            });

        return $this->downloadCsv(
            $rows,
            ['No', 'No KTP', 'Nama', 'Email', 'No HP', 'Alamat'],
            'data-pasien.csv'
        );
    }

    public function pasienPdf()
    {
        $pasiens = User::where('role', 'pasien')->get();

        return Pdf::loadView('admin.exports.pasien-pdf', compact('pasiens'))
            ->setPaper('a4', 'landscape')
            ->download('data-pasien.pdf');
    }

   public function obatExcel()
{
    $rows = Obat::all()
        ->values()
        ->map(function ($obat, $i) {
            return [
                $i + 1,
                $obat->nama_obat ?? $obat->nama ?? '-',
                $obat->kemasan ?? '-',
                $obat->harga ?? 0,
            ];
        });

    return $this->downloadCsv(
        $rows,
        ['No', 'Nama Obat', 'Kemasan', 'Harga'],
        'data-obat.csv'
    );
}


    public function obatPdf()
    {
        $obats = Obat::all();

        return Pdf::loadView('admin.exports.obat-pdf', compact('obats'))
            ->download('data-obat.pdf');
    }

    private function downloadCsv(Collection $rows, array $headings, string $filename)
    {
        return response()->streamDownload(function () use ($rows, $headings) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM + petunjuk delimiter untuk Excel/WPS Indonesia
            fwrite($handle, "\xEF\xBB\xBF");
            fwrite($handle, "sep=;\r\n");

            fputcsv($handle, $headings, ';');

            foreach ($rows as $row) {
                fputcsv($handle, $row, ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
