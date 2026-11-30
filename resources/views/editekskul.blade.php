<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Ekskul</title>
</head>
<body>

    <h2>Edit Ekstrakurikuler</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('ekskul.update', $ekskul->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Ekskul</label><br>
        <input type="text" name="nama_ekskul" value="{{ old('nama_ekskul', $ekskul->nama_ekskul) }}"><br><br>

        <label>Pembina</label><br>
        <input type="text" name="pembina" value="{{ old('pembina', $ekskul->pembina) }}"><br><br>

        <label>Hari</label><br>
        <input type="text" name="hari" value="{{ old('hari', $ekskul->hari) }}"><br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi">{{ old('deskripsi', $ekskul->deskripsi) }}</textarea><br><br>

        @if($ekskul->foto)
            <img src="{{ asset('storage/'.$ekskul->foto) }}" width="100"><br><br>
        @endif
        <label>Ganti Foto (opsional)</label><br>
        <input type="file" name="foto"><br><br>

        <button type="submit">Update</button>
        <a href="{{ route('listekskul') }}">Batal</a>
    </form>

</body>
</html>