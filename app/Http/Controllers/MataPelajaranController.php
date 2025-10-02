<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MataPelajaranController extends Controller
{
    /* ───────────────── INDEX ───────────────── */
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        // search kode / nama
        if ($request->filled('search')) {
            $query->where('kode', 'like', "%{$request->search}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$request->search}%");
        }

        // filter kode awal (misal A*)
        if ($request->filled('filter_kode')) {
            $query->where('kode', 'like', $request->filter_kode.'%');
        }

        // sorting
        $sortBy    = $request->get('sort_by', 'kode');
        $sortOrder = $request->get('sort_order', 'asc');
        if (in_array($sortBy, ['kode','mata_pelajaran']) && in_array($sortOrder, ['asc','desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // paginasi
        $matapelajaran = $query->paginate(5)->withQueryString();
        return view('matapelajaran.index', compact('matapelajaran'));
    }

    /* ───────────────── CREATE + STORE ───────────────── */
    public function create() { return view('matapelajaran.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'kode'           => 'required|string|unique:matapelajaran,kode',
            'mata_pelajaran' => 'required|string',
        ]);

        MataPelajaran::create($request->only('kode','mata_pelajaran'));

        return redirect()->route('matapelajaran.index')
                         ->with('success','Mata pelajaran berhasil ditambahkan.');
    }

    /* ───────────────── EDIT + UPDATE ───────────────── */
    public function edit(string $kode)
    {
        $matapelajaran = MataPelajaran::findOrFail($kode);
        return view('matapelajaran.edit', compact('matapelajaran'));
    }

    public function update(Request $request, string $kode)
    {
        $mp = MataPelajaran::findOrFail($kode);

        $request->validate([
            'mata_pelajaran' => 'required|string',
        ]);

        $mp->update(['mata_pelajaran'=>$request->mata_pelajaran]);

        return redirect()->route('matapelajaran.index')
                         ->with('success','Mata pelajaran berhasil diperbarui.');
    }

    /* ───────────────── DESTROY ───────────────── */
    public function destroy(string $kode)
    {
        MataPelajaran::findOrFail($kode)->delete();

        return redirect()->route('matapelajaran.index')
                         ->with('success','Mata pelajaran berhasil dihapus.');
    }

    /* ───────────────── EXPORT PDF ───────────────── */
    public function exportPdf(Request $request)
    {
        $query = MataPelajaran::query();

        // search kode / nama
        if ($request->filled('search')) {
            $query->where('kode', 'like', "%{$request->search}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$request->search}%");
        }

        // filter kode awal (misal A*)
        if ($request->filled('filter_kode')) {
            $query->where('kode', 'like', $request->filter_kode.'%');
        }

        // sorting
        $sortBy    = $request->get('sort_by', 'kode');
        $sortOrder = $request->get('sort_order', 'asc');
        if (in_array($sortBy, ['kode','mata_pelajaran']) && in_array($sortOrder, ['asc','desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Ambil semua data (tanpa paginasi untuk PDF)
        $matapelajaran = $query->get();

        // Load view untuk PDF
        $pdf = Pdf::loadView('matapelajaran.export', compact('matapelajaran'));
        return $pdf->download('data_mata_pelajaran.pdf');
    }
}