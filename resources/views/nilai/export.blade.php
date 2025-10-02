<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Nilai</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h3 style="text-align:center;">Laporan Data Nilai</h3>
    <table>
        <thead>
            <tr>
                <th>Kode Nilai</th>
                <th>Nama Guru</th>
                <th>Nama Murid</th>
                <th>Mata Pelajaran</th>
                <th>Nilai</th>
                <th>Predikat</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $nilai)
                <tr>
                    <td>{{ $nilai->kode_nilai }}</td>
                    <td>{{ $nilai->guru->nama ?? '-' }}</td>
                    <td>{{ $nilai->murid->nama }}</td>
                    <td>{{ $nilai->mataPelajaran->mata_pelajaran }}</td>
                    <td>{{ $nilai->nilai ?? '-' }}</td>
                    <td>{{ $nilai->predikat ?? '-' }}</td>
                    <td>{{ $nilai->semester ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
