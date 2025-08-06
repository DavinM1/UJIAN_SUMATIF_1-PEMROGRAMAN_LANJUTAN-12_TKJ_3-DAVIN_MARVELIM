<!DOCTYPE html>
<html>
<head>
    <title>Daftar Siswa</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="p-6">
    <h1 class="text-3xl font-bold mb-4">Daftar Siswa</h1>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($students as $student)
            <div class="border rounded-lg p-4 shadow">
                <img src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}" class="mb-2 rounded">
                <h2 class="text-xl font-semibold">{{ $student['nama'] }}</h2>
                <p>Kelas: {{ $student['kelas'] }}</p>
                <p>Hobi: {{ $student['hobi'] }}</p>
                <a href="/students/{{ $student['id'] }}" class="text-blue-500 underline">Lihat Detail</a>
            </div>
        @endforeach
    </div>
</body>
</html>