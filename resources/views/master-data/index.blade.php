<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master Data {{ $config['label'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
<div class="container py-4">
    <h1 class="h3 mb-3">Master Data {{ $config['label'] }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mb-3 d-flex justify-content-between">
        <a class="btn btn-secondary" href="{{ url('/master-data') }}">Menu Master Data</a>
        <a class="btn btn-primary" href="{{ route('master-data.' . $resource . '.create') }}">Tambah {{ $config['label'] }}</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama</th>
                    @if($resource === 'kelurahan')
                        <th>Kecamatan</th>
                    @endif
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    @if($resource === 'kelurahan')
                        <td>{{ optional($item->kecamatan)->name }}</td>
                    @endif
                    <td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a class="btn btn-sm btn-info" href="{{ route('master-data.' . $resource . '.show', $item->id) }}">Lihat</a>
                        <a class="btn btn-sm btn-warning" href="{{ route('master-data.' . $resource . '.edit', $item->id) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('master-data.' . $resource . '.status', $item->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-secondary" type="submit">{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form class="d-inline" method="POST" action="{{ route('master-data.' . $resource . '.destroy', $item->id) }}" onsubmit="return confirm('Hapus permanen data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $resource === 'kelurahan' ? 4 : 3 }}" class="text-center">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
</body>
</html>
