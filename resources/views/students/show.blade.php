<!DOCTYPE html>
<html>
<head>
    <title>Detail Siswa</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="p-6">
    <a href="/students" class="text-blue-500 underline">&larr; Kembali</a>
    <div class="mt-4 max-w-md border rounded-lg p-6 shadow">
        <img src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}" class="mb-4 rounded">
        <h1 class="text-2xl font-bold">{{ $student['nama'] }}</h1>
        <p><strong>Kelas:</strong> {{ $student['kelas'] }}</p>
        <p><strong>Hobi:</strong> {{ $student['hobi'] }}</p>
        <p class="mt-2">{{ $student['deskripsi'] }}</p>
    </div>
</body>
</html>