<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Murid;
use App\Models\Nilai;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NilaiExport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Nilai::with(['guru', 'murid', 'mataPelajaran']);

        // Batasi akses guru hanya ke mata pelajaran mereka
        if (Auth::user()->role === 'guru') {
            $guru = Auth::user()->guru;
            if ($guru && $guru->kode_mata_pelajaran) {
                $query->where('kode_mata_pelajaran', $guru->kode_mata_pelajaran);
            } else {
                $query->whereRaw('1 = 0'); // Jika guru tidak punya mapel, tidak tampilkan data
            }
        }

        if ($request->filled('search')) {
            $query->whereHas('murid', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })->orWhereHas('mataPelajaran', function ($q) use ($request) {
                $q->where('mata_pelajaran', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('sort_by')) {
            $sort = $request->get('sort_by');
            $direction = $request->get('direction', 'asc');
            $query->orderBy($sort, $direction);
        }

        $data = $query->paginate(5)->appends($request->query());

        return view('nilai.index', compact('data'));
    }

    public function guruIndex(Request $request)
    {
        $user = Auth::user();
        $guru = Guru::where('username_user', $user->username)->firstOrFail();

        $query = Nilai::where('nip_guru', $guru->nip)
            ->with(['murid', 'mataPelajaran']);

        // Filter dan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('murid', fn($q) => $q->where('nama', 'like', "%$search%"))
                ->orWhereHas('mataPelajaran', fn($q) => $q->where('mata_pelajaran', 'like', "%$search%"));
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $data = $query->paginate(10);

        return view('guru.nilai.index', compact('data'));
    }

    public function create()
    {
        $guru = Guru::all();
        $murid = Murid::all();
        $mapel = MataPelajaran::all();

        // Cek apakah datanya ada
        if ($guru->isEmpty()) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        return view('nilai.create', compact('guru', 'murid', 'mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip_guru' => [
                'nullable',
                'exists:guru,nip',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $guru = Guru::where('nip', $value)->first();
                        if ($guru && $guru->kode_mata_pelajaran !== $request->kode_mata_pelajaran) {
                            $fail('Guru tidak valid untuk mata pelajaran ini.');
                        }
                    }
                },
            ],
            'nis_murid' => 'required|exists:murid,nis',
            'kode_mata_pelajaran' => 'required|exists:matapelajaran,kode',
            'nilai' => 'nullable|numeric|between:0,100',
            'predikat' => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:255',
        ], [
            'nip_guru' => 'Guru tidak valid untuk mata pelajaran ini.',
        ]);

        // Batasi guru hanya bisa menambah nilai untuk mapel mereka
        if (Auth::user()->role === 'guru') {
            $guru = Auth::user()->guru;
            if (!$guru || $guru->kode_mata_pelajaran !== $request->kode_mata_pelajaran) {
                return back()->withErrors(['kode_mata_pelajaran' => 'Anda hanya dapat menambah nilai untuk mata pelajaran yang Anda ajar.']);
            }
            // Set nip_guru otomatis ke guru yang login
            $request->merge(['nip_guru' => $guru->nip]);
        }

        // Generate kode_nilai otomatis
        $last = Nilai::orderBy('kode_nilai', 'desc')->first();
        $nextNumber = $last ? intval($last->kode_nilai) + 1 : 1;
        $kode_nilai = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Nilai::create([
            'kode_nilai' => $kode_nilai,
            'nip_guru' => $request->nip_guru,
            'nis_murid' => $request->nis_murid,
            'kode_mata_pelajaran' => $request->kode_mata_pelajaran,
            'nilai' => $request->nilai,
            'predikat' => $request->predikat,
            'semester' => $request->semester,
        ]);

        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil ditambahkan');
    }

    public function edit($kode_nilai)
    {
        $nilai = Nilai::where('kode_nilai', $kode_nilai)->firstOrFail();
        $guru = Guru::all();
        $murid = Murid::all();
        $mapel = MataPelajaran::all();

        return view('nilai.edit', [
            'row' => $nilai,
            'guru' => $guru,
            'murid' => $murid,
            'mapel' => $mapel,
        ]);
    }

    public function update(Request $request, $kode_nilai)
    {
        $nilai = Nilai::where('kode_nilai', $kode_nilai)->firstOrFail();

        // Batasi akses guru
        if (Auth::user()->role === 'guru') {
            $guru = Auth::user()->guru;
            if (!$guru || $nilai->kode_mata_pelajaran !== $guru->kode_mata_pelajaran) {
                abort(403, 'Anda tidak memiliki akses untuk mengedit nilai ini.');
            }
            // Set nip_guru otomatis ke guru yang login
            $request->merge(['nip_guru' => $guru->nip]);
        }

        $request->validate([
            'nip_guru' => [
                'nullable',
                'exists:guru,nip',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $guru = Guru::where('nip', $value)->first();
                        if ($guru && $guru->kode_mata_pelajaran !== $request->kode_mata_pelajaran) {
                            $fail('Guru tidak valid untuk mata pelajaran ini.');
                        }
                    }
                },
            ],
            'nis_murid' => 'required|exists:murid,nis',
            'kode_mata_pelajaran' => 'required|exists:matapelajaran,kode',
            'nilai' => 'nullable|numeric|between:0,100',
            'predikat' => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:255',
        ], [
            'nip_guru' => 'Guru tidak valid untuk mata pelajaran ini.',
        ]);

        $nilai->update($request->only([
            'nip_guru',
            'nis_murid',
            'kode_mata_pelajaran',
            'nilai',
            'predikat',
            'semester',
        ]));

        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil diperbarui');
    }

    public function destroy($kode_nilai)
    {
        $nilai = Nilai::where('kode_nilai', $kode_nilai)->firstOrFail();

        // Batasi akses guru
        if (Auth::user()->role === 'guru') {
            $guru = Auth::user()->guru;
            if (!$guru || $nilai->kode_mata_pelajaran !== $guru->kode_mata_pelajaran) {
                abort(403, 'Anda tidak memiliki akses untuk menghapus nilai ini.');
            }
        }

        $nilai->delete();
        return back()->with('success', 'Data nilai berhasil dihapus');
    }

    public function exportPdf(Request $request)
    {
        $query = Nilai::with(['guru', 'murid', 'mataPelajaran']);

        // Batasi akses guru
        if (Auth::user()->role === 'guru') {
            $guru = Auth::user()->guru;
            if ($guru && $guru->kode_mata_pelajaran) {
                $query->where('kode_mata_pelajaran', $guru->kode_mata_pelajaran);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('search')) {
            $query->whereHas('murid', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })->orWhereHas('mataPelajaran', function ($q) use ($request) {
                $q->where('mata_pelajaran', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('nilai.export', compact('data'));
        return $pdf->download('data_nilai.pdf');
    }

    public function exportWord(Request $request)
    {
        $query = Nilai::with(['guru', 'murid', 'mataPelajaran']);

        // Batasi akses guru
        if (Auth::user()->role === 'guru') {
            $guru = Auth::user()->guru;
            if ($guru && $guru->kode_mata_pelajaran) {
                $query->where('kode_mata_pelajaran', $guru->kode_mata_pelajaran);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('search')) {
            $query->whereHas('murid', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })->orWhereHas('mataPelajaran', function ($q) use ($request) {
                $q->where('mata_pelajaran', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $data = $query->get();

        // Buat dokumen Word
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $section->addTitle('Rekap Nilai Siswa', 1);

        // Tambahkan tabel
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 80]);
        
        // Header tabel
        $table->addRow();
        $table->addCell(1500)->addText('Kode Nilai', ['bold' => true]);
        $table->addCell(3000)->addText('Nama Guru', ['bold' => true]);
        $table->addCell(3000)->addText('Nama Murid', ['bold' => true]);
        $table->addCell(3000)->addText('Mata Pelajaran', ['bold' => true]);
        $table->addCell(1500)->addText('Nilai', ['bold' => true]);
        $table->addCell(1500)->addText('Predikat', ['bold' => true]);
        $table->addCell(1500)->addText('Semester', ['bold' => true]);

        // Isi tabel
        foreach ($data as $nilai) {
            $table->addRow();
            $table->addCell(1500)->addText($nilai->kode_nilai ?? '-');
            $table->addCell(3000)->addText($nilai->guru->nama ?? '-');
            $table->addCell(3000)->addText($nilai->murid->nama ?? '-');
            $table->addCell(3000)->addText($nilai->mataPelajaran->mata_pelajaran ?? '-');
            $table->addCell(1500)->addText($nilai->nilai ?? '-');
            $table->addCell(1500)->addText($nilai->predikat ?? '-');
            $table->addCell(1500)->addText($nilai->semester ?? '-');
        }

        // Simpan dokumen
        $fileName = 'data_nilai_' . date('YmdHis') . '.docx';
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $tempFile = storage_path('app/public/' . $fileName);
        $objWriter->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function exportExcel(Request $request)
    {
        $query = Nilai::with(['guru', 'murid', 'mataPelajaran']);

        // Batasi akses guru
        if (Auth::user()->role === 'guru') {
            $guru = Auth::user()->guru;
            if ($guru && $guru->kode_mata_pelajaran) {
                $query->where('kode_mata_pelajaran', $guru->kode_mata_pelajaran);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('search')) {
            $query->whereHas('murid', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })->orWhereHas('mataPelajaran', function ($q) use ($request) {
                $q->where('mata_pelajaran', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $data = $query->get();

        return Excel::download(new NilaiExport($data), 'data_nilai_' . date('YmdHis') . '.xlsx');
    }
}