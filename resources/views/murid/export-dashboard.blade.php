<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Nilai Murid</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        h3 { text-align: center; }
    </style>
</head>
<body>
    <h3>Data Nilai - {{ $murid->nama }}</h3>
    <p><strong>Semester:</strong> {{ request('semester') ?: 'Semua' }}</p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Nilai</th>
                <th>Predikat</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($nilai as $n)
            <tr>
                <td>{{ $n->kode_nilai }}</td>
                <td>{{ $n->mataPelajaran->mata_pelajaran ?? '-' }}</td>
                <td>{{ $n->guru->nama ?? '-' }}</td>
                <td>{{ $n->nilai }}</td>
                <td>{{ $n->predikat }}</td>
                <td>{{ $n->semester }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
