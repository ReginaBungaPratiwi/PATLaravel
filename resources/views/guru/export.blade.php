<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Guru</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            padding: 6px;
            border: 1px solid #000;
            text-align: left;
        }
        th {
            background: #eee;
        }
    </style>
</head>
<body>
    <h3>Data Guru</h3>
    <table>
        <thead>
            <tr>
                <th>NIP</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No Telp</th>
                <th>JK</th>
                <th>Tgl Lahir</th>
                <th>Username</th>
                <th>Mata Pelajaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guru as $g)
            <tr>
                <td>{{ $g->nip }}</td>
                <td>{{ $g->nama }}</td>
                <td>{{ $g->email }}</td>
                <td>{{ $g->no_telp }}</td>
                <td>{{ $g->jenis_kelamin }}</td>
                <td>{{ $g->tgl_lahir }}</td>
                <td>{{ $g->username_user }}</td>
                <td>{{ $g->mataPelajaran->mata_pelajaran ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>