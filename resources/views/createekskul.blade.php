<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ekskul</title>
</head>
<body>

    <h2>Tambah Ekstrakurikuler</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('ekskul.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Ekskul</label><br>
        <input type="text" name="nama_ekskul" value="{{ old('nama_ekskul') }}"><br><br>

        <label>Pembina</label><br>
        <input type="text" name="pembina" value="{{ old('pembina') }}"><br><br>

        <label>Hari</label><br>
        <input type="date" name="hari" value="{{ old('hari') }}"><br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi">{{ old('deskripsi') }}</textarea><br><br>

        <label>Foto</label><br>
        <input type="file" name="foto"><br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('listekskul') }}">Batal</a>
    </form>

</body>
</html>