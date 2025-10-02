<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Murid;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Nilai;


class MuridController extends Controller
{
    /* ------------------------------------------------------------------ */
    /* INDEX – list + filter + sort + paginate + optional export query   */
    /* ------------------------------------------------------------------ */
    public function index(Request $request)
    {
        $query = Murid::with('user');

        /* search */
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->where('nama',  'like', "%$s%")
                ->orWhere('nis', 'like', "%$s%")
                ->orWhere('kelas','like', "%$s%"));
        }

        /* filter */
        if ($request->filled('filter_jk')) {
            $query->where('jenis_kelamin', $request->filter_jk);
        }

        /* sort */
        $sortBy    = $request->get('sort_by', 'nis');
        $sortOrder = $request->get('sort_order', 'asc');
        if (in_array($sortBy, ['nis','nama','kelas','tgl_lahir']) && in_array($sortOrder, ['asc','desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        /* ------ export? ------ */
        if ($request->get('export') === 'pdf') {
            $murid = $query->orderBy('nis')->get();
            $pdf   = Pdf::loadView('murid.export', compact('murid'));
            return $pdf->download('data_murid.pdf');
        }

        /* pagination */
        $murid = $query->paginate(5)->withQueryString();   // 15/baris

        return view('murid.index', compact('murid'));
    }

    /* ------------------------------------------------------------------ */
    /* CREATE + STORE                                                     */
    /* ------------------------------------------------------------------ */
    public function create()
    {
        $users = User::where('role','murid')->get();
        return view('murid.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis'            => 'required|string|unique:murid,nis',
            'nama'           => 'required|string',
            'kelas'          => 'required|string',
            'no_telp'        => 'nullable|string',
            'jenis_kelamin'  => 'required|in:L,P',
            'tgl_lahir'      => 'required|date',
            'username_user'  => 'required|string|exists:users,username',
        ]);

        Murid::create($request->only([
            'nis','nama','kelas','no_telp',
            'jenis_kelamin','tgl_lahir','username_user'
        ]));

        return redirect()->route('murid.index')
                         ->with('success','Data murid berhasil ditambahkan.');
    }

    /* ------------------------------------------------------------------ */
    /* EDIT + UPDATE                                                      */
    /* ------------------------------------------------------------------ */
    public function edit(string $nis)
    {
        $murid = Murid::findOrFail($nis);
        $users = User::where('role','murid')->get();

        return view('murid.edit', compact('murid','users'));
    }

    public function update(Request $request, string $nis)
    {
        $murid = Murid::findOrFail($nis);

        $request->validate([
            'nama'           => 'required|string',
            'kelas'          => 'required|string',
            'no_telp'        => 'nullable|string',
            'jenis_kelamin'  => 'required|in:L,P',
            'tgl_lahir'      => 'required|date',
            'username_user'  => 'required|string|exists:users,username',
        ]);

        $murid->update($request->only([
            'nama','kelas','no_telp',
            'jenis_kelamin','tgl_lahir','username_user'
        ]));

        return redirect()->route('murid.index')
                         ->with('success','Data murid berhasil diperbarui.');
    }

    /* ------------------------------------------------------------------ */
    /* DESTROY                                                            */
    /* ------------------------------------------------------------------ */
    public function destroy(string $nis)
    {
        Murid::findOrFail($nis)->delete();

        return redirect()->route('murid.index')
                         ->with('success','Data murid berhasil dihapus.');
    }

    /* ------------------------------------------------------------------ */
    /* EXPORT (URL khusus)                                                */
    /* ------------------------------------------------------------------ */
    public function exportPdf(Request $request)
    {
        // gunakan logika filter yg sama supaya konsisten
        return $this->index($request->merge(['export' => 'pdf']));
    }

    public function dashboard()
{
    $nis = Auth::user()->murid->nis;
    $nilai = Nilai::where('nis_murid', $nis)->get();
    return view('murid.dashboard', compact('nilai'));
}

}
