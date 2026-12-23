<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail {{ $config['label'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
<div class="container py-4">
    <h1 class="h3">Detail {{ $config['label'] }}</h1>
    <table class="table table-bordered">
        @if($resource === 'kelurahan')
            <tr><th>Kecamatan</th><td>{{ optional($item->kecamatan)->name }}</td></tr>
        @endif
        <tr><th>Nama</th><td>{{ $item->name }}</td></tr>
        <tr><th>Status</th><td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td></tr>
    </table>
    <a class="btn btn-warning" href="{{ route('master-data.' . $resource . '.edit', $item->id) }}">Edit</a>
    <a class="btn btn-secondary" href="{{ route('master-data.' . $resource . '.index') }}">Kembali</a>
</div>
</body>
</html>
