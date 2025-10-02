<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Guru;
use App\Models\Murid;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function admin(Request $request)
    {
        // Logika admin tetap sama seperti sebelumnya
        $userCount = User::count();
        $guruCount = Guru::count();
        $muridCount = Murid::count();
        $mapelCount = MataPelajaran::count();
        $nilaiCount = Nilai::count();

        $semester = $request->input('semester', 'Ganjil');

        $nilaiPerMapel = Nilai::select('matapelajaran.mata_pelajaran', DB::raw('AVG(nilai.nilai) as rata_nilai'))
            ->join('matapelajaran', 'nilai.kode_mata_pelajaran', '=', 'matapelajaran.kode')
            ->where('nilai.semester', $semester)
            ->whereNotNull('nilai.nilai')
            ->groupBy('matapelajaran.mata_pelajaran')
            ->get();

        Log::info('Nilai per Mata Pelajaran (Admin)', [
            'semester' => $semester,
            'nilaiPerMapel' => $nilaiPerMapel->toArray()
        ]);

        $labels = $nilaiPerMapel->pluck('mata_pelajaran')->toArray();
        $data = $nilaiPerMapel->pluck('rata_nilai')->map(function ($item) {
            return $item !== null ? round($item, 2) : 0;
        })->toArray();
        $colors = [
            '#4e73df', '#1cc88a', '#f6c23e', '#e74a3b', '#36b9cc',
            '#5a5c69', '#858796', '#5e4fa2', '#ff9f40', '#9b59b6'
        ];
        $colors = array_slice($colors, 0, count($labels));

        $tableData = $nilaiPerMapel->map(function ($item) {
            return [
                'mata_pelajaran' => $item->mata_pelajaran,
                'rata_nilai' => $item->rata_nilai !== null ? round($item->rata_nilai, 2) : 0
            ];
        })->toArray();

        return view('dashboard', compact(
            'userCount', 'guruCount', 'muridCount', 'mapelCount', 'nilaiCount',
            'labels', 'data', 'colors', 'semester', 'tableData'
        ));
    }

    public function guru(Request $request)
    {
        $user = Auth::user();
        $guru = Guru::where('username_user', $user->username)->first();
        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $mapel = $guru->mataPelajaran; // Relasi ke mata pelajaran yang diajar

        // Ambil semester dari request, default ke 'Ganjil'
        $semester = $request->input('semester', 'Ganjil');

        // Query untuk rata-rata nilai per mata pelajaran yang diajar guru
        $nilaiPerMapel = Nilai::select('matapelajaran.mata_pelajaran', DB::raw('AVG(nilai.nilai) as rata_nilai'))
            ->join('matapelajaran', 'nilai.kode_mata_pelajaran', '=', 'matapelajaran.kode')
            ->join('guru', 'nilai.nip_guru', '=', 'guru.nip')
            ->where('guru.nip', $guru->nip)
            ->where('nilai.semester', $semester)
            ->whereNotNull('nilai.nilai')
            ->groupBy('matapelajaran.mata_pelajaran')
            ->get();

        // Log untuk debugging
        Log::info('Nilai per Mata Pelajaran (Guru)', [
            'username' => $user->username,
            'nip' => $guru->nip,
            'semester' => $semester,
            'nilaiPerMapel' => $nilaiPerMapel->toArray()
        ]);

        // Format data untuk grafik dan tabel
        $labels = $nilaiPerMapel->pluck('mata_pelajaran')->toArray();
        $data = $nilaiPerMapel->pluck('rata_nilai')->map(function ($item) {
            return $item !== null ? round($item, 2) : 0;
        })->toArray();
        $colors = [
            '#4e73df', '#1cc88a', '#f6c23e', '#e74a3b', '#36b9cc',
            '#5a5c69', '#858796', '#5e4fa2', '#ff9f40', '#9b59b6'
        ];
        $colors = array_slice($colors, 0, count($labels));

        // Data untuk tabel
        $tableData = $nilaiPerMapel->map(function ($item) {
            return [
                'mata_pelajaran' => $item->mata_pelajaran,
                'rata_nilai' => $item->rata_nilai !== null ? round($item->rata_nilai, 2) : 0
            ];
        })->toArray();

        return view('guru.dashboard', compact(
            'guru', 'mapel', 'labels', 'data', 'colors', 'semester', 'tableData'
        ));
    }

    public function edit()
    {
        $user = Auth::user();
        $guru = Guru::where('username_user', $user->username)->firstOrFail();
        $matapelajaran = MataPelajaran::all();

        return view('guru.dashboard-edit', compact('guru', 'matapelajaran'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $guru = Guru::where('username_user', $user->username)->firstOrFail();

        $request->validate([
            'nama' => 'required|string',
            'email' => 'required|email|unique:guru,email,' . $guru->nip . ',nip',
            'no_telp' => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'kode_mata_pelajaran' => 'nullable|string|exists:matapelajaran,kode',
        ]);

        $guru->update($request->all());

        return redirect()->route('guru.dashboard')->with('success', 'Profil berhasil diperbarui.');
    }

    public function murid(Request $request)
    {
        $user = Auth::user();
        $murid = Murid::where('username_user', $user->username)->first();
        $nilai = collect();

        if ($murid) {
            $query = Nilai::where('nis_murid', $murid->nis)
                ->with('mataPelajaran', 'guru');

            if ($request->filled('semester')) {
                $semesterInput = strtolower($request->semester);
                if (in_array($semesterInput, ['ganjil', 'genap'])) {
                    $query->where('semester', $semesterInput);
                }
            }

            $nilai = $query->get();
        }

        if ($request->get('export') === 'pdf') {
            $pdf = Pdf::loadView('murid.export-dashboard', compact('nilai', 'murid'));
            return $pdf->download('nilai_murid.pdf');
        }

        return view('murid.dashboard', compact('nilai', 'murid'));
    }

    public function editProfil()
    {
        $user = Auth::user();
        $murid = Murid::where('username_user', $user->username)->firstOrFail();

        return view('murid.edit_profil', compact('murid'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $murid = Murid::where('username_user', $user->username)->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:20|unique:murids,nis,' . $murid->id,
            'alamat' => 'nullable|string|max:255',
        ]);

        $murid->update($request->only(['nama', 'nis', 'alamat']));

        return redirect()->route('murid.dashboard')->with('success', 'Profil berhasil diperbarui.');
    }
}