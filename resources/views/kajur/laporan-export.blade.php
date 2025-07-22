<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan Mahasiswa</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>Laporan Pengaduan Mahasiswa</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Kelas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $index => $laporan)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $laporan->judul }}</td>
                    <td>{{ $laporan->nama }}</td>
                    <td>{{ $laporan->nim }}</td>
                    <td>{{ $laporan->kelas }}</td>
                    <td>
                        @switch($laporan->status)
                            @case('menunggu') Menunggu @break
                            @case('diproses') Diproses @break
                            @case('selesai') Selesai @break
                            @default -
                        @endswitch
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data pengaduan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
