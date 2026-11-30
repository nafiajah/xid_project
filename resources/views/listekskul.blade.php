<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Ekskul</title>
</head>
<body>

    <h2>Daftar Ekstrakurikuler</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Ekskul</th>
            <th>Pembina</th>
            <th>Hari</th>
            <th>Deskripsi</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
        @forelse($ekskuls as $index => $ekskul)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $ekskul->nama_ekskul }}</td>
            <td>{{ $ekskul->pembina ?? '-' }}</td>
            <td>{{ $ekskul->hari ?? '-' }}</td>
            <td>{{ $ekskul->deskripsi ?? '-' }}</td>
            <td>
                @if($ekskul->foto)
                    <img src="{{ asset('storage/'.$ekskul->foto) }}" width="80">
                @else
                    -
                @endif
            </td>
            <td>
                <div style="display: flex; gap: 5px; align-items: center;">
                    {{-- Tombol Detail --}}
                    <a href="{{ route('ekskul.show', $ekskul->id) }}" style="text-decoration: none;">
                        <button type="button" style="background-color: #3b82f6; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Detail</button>
                    </a>

                    {{-- Tombol Edit --}}
                    <a href="{{ route('ekskul.edit', $ekskul->id) }}" style="text-decoration: none;">
                        <button type="button" style="background-color: #eab308; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Edit</button>
                    </a>

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('ekskul.destroy', $ekskul->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background-color: #ef4444; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">Belum ada data ekskul.</td>
        </tr>
        @endforelse
    </table>
    <a href="{{ route('ekskul.pdf') }}" style="display: inline-block; margin-top: 15px; background-color: #10b981; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px;">Download PDF</a>
    <a href="{{ route('ekskul.create') }}" style="display: inline-block; margin-top: 15px; background-color: #3b82f6; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px;">Tambah Ekskul</a>

    <a href="{{ route('ekskul.excel') }}" style="display: inline-block; margin-top: 15px; background-color: #f59e0b; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px;">Download Excel</a><a href=""></a>
</body>
</html>