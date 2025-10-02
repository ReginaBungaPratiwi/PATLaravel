<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::with(['mataPelajaran']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('nip', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('filter_jk')) {
            $query->where('jenis_kelamin', $request->filter_jk);
        }

        $sortBy = $request->get('sort_by', 'nip');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Gunakan paginate dengan 10 item per halaman
        $guru = $query->paginate(5);

        if ($request->get('export') === 'pdf') {
            // Untuk export PDF, ambil semua data tanpa pagination
            $allGuru = $query->get();
            $pdf = Pdf::loadView('guru.export', ['guru' => $allGuru]);
            return $pdf->download('data_guru.pdf');
        }

        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        $users = User::where('role', 'guru')->get();
        $matapelajaran = MataPelajaran::all();

        return view('guru.create', compact('users', 'matapelajaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => [
                'required',
                'string',
                'max:20',
                'unique:guru,nip',
                'regex:/^[0-9]+$/'
            ],
            'nama' => 'required|string',
            'email' => 'required|email|unique:guru,email',
            'no_telp' => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'username_user' => 'required|string|exists:users,username',
            'kode_mata_pelajaran' => 'nullable|string|exists:matapelajaran,kode',
        ], [
            'nip.regex' => 'NIP tidak valid. Harus berisi angka saja.',
            'nip.max' => 'NIP tidak boleh lebih dari 20 digit.'
        ]);

        Guru::create($request->all());

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit($nip)
    {
        $guru = Guru::where('nip', $nip)->firstOrFail();
        $users = User::where('role', 'guru')->get();
        $matapelajaran = MataPelajaran::all();

        return view('guru.edit', compact('guru', 'users', 'matapelajaran'));
    }

    public function update(Request $request, $nip)
    {
        $guru = Guru::where('nip', $nip)->firstOrFail();

        $request->validate([
            'nip' => [
                'required',
                'string',
                'max:20',
                'unique:guru,nip,' . $guru->nip . ',nip',
                'regex:/^[0-9]+$/'
            ],
            'nama' => 'required|string',
            'email' => 'required|email|unique:guru,email,' . $guru->nip . ',nip',
            'no_telp' => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'username_user' => 'required|string|exists:users,username',
            'kode_mata_pelajaran' => 'nullable|string|exists:matapelajaran,kode',
        ], [
            'nip.regex' => 'NIP tidak valid. Harus berisi angka saja.',
            'nip.max' => 'NIP tidak boleh lebih dari 20 digit.'
        ]);

        $guru->update($request->all());

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($nip)
    {
        $guru = Guru::where('nip', $nip)->firstOrFail();
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    public function dashboard()
    {
        $guru = Auth::user()->guru;
        $mapel = $guru->mataPelajaran;
        return view('guru.dashboard', compact('mapel'));
    }
}