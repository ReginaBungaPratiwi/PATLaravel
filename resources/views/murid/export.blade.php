<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Murid</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #ddd;
        }
        h2 {
            text-align: center;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <h2>Data Murid</h2>
    <table>
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>No Telp</th>
                <th>Jenis Kelamin</th>
                <th>Tgl Lahir</th>
                <th>Username</th>
            </tr>
        </thead>
        <tbody>
            @foreach($murid as $m)
            <tr>
                <td>{{ $m->nis }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->kelas }}</td>
                <td>{{ $m->no_telp ?? '-' }}</td>
                <td>{{ $m->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>{{ $m->tgl_lahir }}</td>
                <td>{{ $m->username_user }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>