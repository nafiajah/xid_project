<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - {{ $ekskul->nama_ekskul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans p-6">

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-8 border border-gray-100">
        
        {{-- Tombol Kembali --}}
        <a href="{{ route('listekskul') }}" class="text-blue-600 hover:underline text-sm font-medium mb-6 inline-block">
            &larr; Kembali ke Daftar Ekskul
        </a>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $ekskul->nama_ekskul }}</h1>

        {{-- Tampilkan Foto jika ada --}}
        @if($ekskul->foto)
            <div class="mb-6">
                <img src="{{ asset('storage/' . $ekskul->foto) }}" alt="{{ $ekskul->nama_ekskul }}" class="w-full h-64 object-cover rounded-lg shadow-sm">
            </div>
        @endif

        <div class="space-y-4 border-t border-gray-100 pt-4">
            <div>
                <span class="text-xs font-semibold text-gray-500 uppercase">Pembina</span>
                <p class="text-lg font-medium text-gray-800">{{ $ekskul->pembina ?? 'Belum ditentukan' }}</p>
            </div>

            <div>
                <span class="text-xs font-semibold text-gray-500 uppercase">Jadwal / Hari</span>
                <p class="text-lg font-medium text-gray-800">{{ $ekskul->hari ?? 'Belum ada jadwal' }}</p>
            </div>

            <div>
                <span class="text-xs font-semibold text-gray-500 uppercase">Deskripsi</span>
                <p class="text-gray-700 leading-relaxed mt-1">{{ $ekskul->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>
        </div>

    </div>

</body>
</html>