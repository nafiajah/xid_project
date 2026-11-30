<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ekskul</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
        }

        th {
            background-color: #eeeeee;
        }
    </style>
</head>
<body>
    <h2>Daftar Ekskul</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Ekskul</th>
                <th>Pembina</th>
                <th>Hari</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($ekskul as $listekskul)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $listekskul->nama_ekskul }}</td>
                    <td>{{ $listekskul->pembina }}</td>
                    <td>{{ $listekskul->hari }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        Belum ada data ekskul.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>