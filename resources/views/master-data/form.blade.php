<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $item ? 'Edit' : 'Tambah' }} {{ $config['label'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
<div class="container py-4">
    <h1 class="h3">{{ $item ? 'Edit' : 'Tambah' }} {{ $config['label'] }}</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $item ? route('master-data.' . $resource . '.update', $item->id) : route('master-data.' . $resource . '.store') }}">
        @csrf
        @if($item)
            @method('PUT')
        @endif

        @if($resource === 'kelurahan')
            <div class="form-group">
                <label for="kecamatan_id">Kecamatan</label>
                <select id="kecamatan_id" name="kecamatan_id" class="form-control" required>
                    <option value="">Pilih Kecamatan</option>
                    @foreach($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->id }}" {{ (string) old('kecamatan_id', $item ? $item->kecamatan_id : '') === (string) $kecamatan->id ? 'selected' : '' }}>
                            {{ $kecamatan->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="form-group">
            <label for="name">Nama {{ $config['label'] }}</label>
            <input id="name" name="name" class="form-control" value="{{ old('name', $item ? $item->name : '') }}" required maxlength="150">
        </div>

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="{{ route('master-data.' . $resource . '.index') }}">Batal</a>
    </form>
</div>
</body>
</html>
