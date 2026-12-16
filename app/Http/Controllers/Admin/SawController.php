<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SawCriteria;
use App\Models\SawEvaluation;
use App\Services\SawService;
use Illuminate\Http\Request;

class SawController extends Controller
{
    protected SawService $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    /**
     * Tampilkan Halaman Utama SPK SAW (Tab Kriteria, Penilaian, Perhitungan & Hasil)
     */
    public function index(Request $request)
    {
        $criteria = SawCriteria::orderBy('order', 'asc')->get();
        $products = Product::all();
        $evaluations = SawEvaluation::all()->groupBy('product_id');

        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $sawData = $this->sawService->calculate($month, $year);

        return view('admin.saw.index', compact('criteria', 'products', 'evaluations', 'sawData', 'month', 'year'));
    }

    /**
     * Simpan Kriteria Baru
     */
    public function storeCriteria(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:saw_criteria,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:benefit,cost',
            'weight' => 'required|numeric|min:0',
            'order' => 'nullable|integer',
        ]);

        SawCriteria::create([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'type' => $request->type,
            'weight' => $request->weight,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.saw.index')->with('success', 'Kriteria berhasil ditambahkan!');
    }

    /**
     * Update Kriteria
     */
    public function updateCriteria(Request $request, $id)
    {
        $criterion = SawCriteria::findOrFail($id);

        $request->validate([
            'code' => 'required|string|max:20|unique:saw_criteria,code,' . $criterion->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:benefit,cost',
            'weight' => 'required|numeric|min:0',
            'order' => 'nullable|integer',
        ]);

        $criterion->update([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'type' => $request->type,
            'weight' => $request->weight,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.saw.index')->with('success', 'Kriteria berhasil diperbarui!');
    }

    /**
     * Hapus Kriteria
     */
    public function destroyCriteria($id)
    {
        $criterion = SawCriteria::findOrFail($id);
        $criterion->delete();

        return redirect()->route('admin.saw.index')->with('success', 'Kriteria berhasil dihapus!');
    }

    /**
     * Simpan / Perbarui Nilai Alternatif Produk
     */
    public function saveEvaluations(Request $request)
    {
        $evalData = $request->input('eval', []);

        foreach ($evalData as $productId => $criteriaValues) {
            foreach ($criteriaValues as $criteriaId => $value) {
                SawEvaluation::updateOrCreate(
                    [
                        'product_id' => $productId,
                        'criteria_id' => $criteriaId,
                    ],
                    [
                        'value' => (float) $value,
                    ]
                );
            }
        }

        return redirect()->route('admin.saw.index')->with('success', 'Nilai alternatif produk berhasil disimpan!');
    }

    /**
     * Terapkan Hasil Perhitungan SAW ke Database (Best Seller)
     */
    public function apply(Request $request)
    {
        $topN = max(1, (int) $request->input('top_n', 3));
        $result = $this->sawService->applyResults($topN);

        if ($result['status']) {
            return redirect()->route('admin.saw.index')->with('success', $result['message'] . " Produk Terpilih #1: {$result['top_product']} (Skor: {$result['top_score']})");
        }

        return redirect()->route('admin.saw.index')->with('error', $result['message']);
    }
}