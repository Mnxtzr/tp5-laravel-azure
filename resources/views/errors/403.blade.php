<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link rel="stylesheet" href="{{ asset('css/form-rak.css') }}">
</head>
<body>
    <h1>403 - Akses Ditolak</h1>
    <p>{{ $exception->getMessage() ?: 'Kamu tidak punya hak akses ke halaman ini.' }}</p>
    <p><a class="balik" href="{{ route('rak.index') }}">Kembali ke Daftar Rak</a></p>
</body>
</html>
