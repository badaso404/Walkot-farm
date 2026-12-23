<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master Data</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
<div class="container py-4">
    <h1 class="h3 mb-3">Master Data</h1>
    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="{{ route('master-data.kecamatan.index') }}">Kecamatan</a>
        <a class="list-group-item list-group-item-action" href="{{ route('master-data.kelurahan.index') }}">Kelurahan</a>
        <a class="list-group-item list-group-item-action" href="{{ route('master-data.jenis-tanaman.index') }}">Jenis Tanaman</a>
        <a class="list-group-item list-group-item-action" href="{{ route('master-data.satuan.index') }}">Satuan</a>
    </div>
</div>
</body>
</html>
