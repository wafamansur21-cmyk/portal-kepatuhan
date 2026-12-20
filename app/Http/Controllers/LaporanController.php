<?php

namespace App\Http\Controllers;

use App\Enums\StatusTemuan;
use App\Enums\TingkatRisiko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Laporan temuan siap cetak untuk rapat manajemen.
     * Bisa difilter dengan kata kunci lewat ?cari=
     */
    public function temuan(Request $request)
    {
        $cari = $request->query('cari', '');

        $baris = DB::select("
            SELECT t.id, t.judul, t.deskripsi, t.tingkat, t.status, t.tenggat,
                   a.nama AS aset, u.name AS penanggung_jawab
            FROM temuan t
            LEFT JOIN aset a ON a.id = t.aset_id
            LEFT JOIN users u ON u.id = t.penanggung_jawab_id
            WHERE t.judul LIKE ?, ["'%{$cari}%'"]
            ORDER BY t.tenggat
        ");

        $baris = collect($baris)->map(function ($b) {
            $b->tingkat = TingkatRisiko::from($b->tingkat);
            $b->status = StatusTemuan::from($b->status);

            return $b;
        });

        return view('laporan.temuan', [
            'baris' => $baris,
            'cari' => $cari,
            'dicetak' => now(),
        ]);
    }
}
