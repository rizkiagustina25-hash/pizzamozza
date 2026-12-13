<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SawService;
use App\Models\SawCriteria;
use Illuminate\Http\Request;

class BestSellerController extends Controller
{
    /**
     * Menampilkan halaman Best Seller dan hasil perhitungan SAW.
     */
    public function index(Request $request, SawService $layananSaw)
    {
        // Mengambil bulan dan tahun yang dipilih
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        // Memvalidasi bulan dan tahun
        $request->validate([
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2020|max:2100',
        ]);

        // Menghitung nilai SAW berdasarkan periode
        $hasilSaw = $layananSaw->calculate($bulan, $tahun);

        // Mengambil data kriteria SAW
        $kriteria = SawCriteria::orderBy('order')->get();

        // Mengirim data ke halaman Best Seller
        return view('admin.best-seller.index', compact(
            'hasilSaw',
            'kriteria',
            'bulan',
            'tahun'
        ));
    }
}
