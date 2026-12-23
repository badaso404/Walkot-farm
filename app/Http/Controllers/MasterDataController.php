<?php

namespace App\Http\Controllers;

use App\Models\MasterKecamatan;
use App\Models\MasterKelurahan;
use App\Models\MasterJenisTanaman;
use App\Models\MasterSatuan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MasterDataController extends Controller
{
    private $resources = [
        'kecamatan' => [
            'label' => 'Kecamatan',
            'model' => MasterKecamatan::class,
            'route' => 'kecamatan',
        ],
        'kelurahan' => [
            'label' => 'Kelurahan',
            'model' => MasterKelurahan::class,
            'route' => 'kelurahan',
        ],
        'jenis-tanaman' => [
            'label' => 'Jenis Tanaman',
            'model' => MasterJenisTanaman::class,
            'route' => 'jenis-tanaman',
        ],
        'satuan' => [
            'label' => 'Satuan',
            'model' => MasterSatuan::class,
            'route' => 'satuan',
        ],
    ];

    public function index(Request $request)
    {
        $config = $this->config($request);
        $items = $config['model']::with($request->route('resource') === 'kelurahan' ? ['kecamatan'] : [])
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('master-data.index', [
            'items' => $items,
            'resource' => $request->route('resource'),
            'config' => $config,
        ]);
    }

    public function create(Request $request)
    {
        $resource = $request->route('resource');
        return view('master-data.form', [
            'resource' => $resource,
            'config' => $this->config($request),
            'item' => null,
            'kecamatans' => $resource === 'kelurahan' ? MasterKecamatan::where('is_active', true)->orderBy('name')->get() : collect(),
        ]);
    }

    public function store(Request $request)
    {
        $resource = $request->route('resource');
        $data = $this->validateData($request, $resource);
        $model = $this->config($request)['model'];
        $item = new $model();
        $item->fill($data);
        $item->is_active = true;
        $item->save();

        return redirect()->route('master-data.' . $resource . '.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(Request $request, $id)
    {
        $config = $this->config($request);
        $item = $config['model']::with($request->route('resource') === 'kelurahan' ? ['kecamatan'] : [])
            ->findOrFail($id);

        return view('master-data.show', [
            'item' => $item,
            'resource' => $request->route('resource'),
            'config' => $config,
        ]);
    }

    public function edit(Request $request, $id)
    {
        $resource = $request->route('resource');
        $item = $this->config($request)['model']::findOrFail($id);

        return view('master-data.form', [
            'resource' => $resource,
            'config' => $this->config($request),
            'item' => $item,
            'kecamatans' => $resource === 'kelurahan' ? MasterKecamatan::orderBy('name')->get() : collect(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $resource = $request->route('resource');
        $data = $this->validateData($request, $resource, $id);
        $item = $this->config($request)['model']::findOrFail($id);
        $item->fill($data);
        $item->save();

        return redirect()->route('master-data.' . $resource . '.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function toggle(Request $request, $id)
    {
        $item = $this->config($request)['model']::findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();

        return back()->with('success', $item->is_active ? 'Data berhasil diaktifkan.' : 'Data berhasil dinonaktifkan.');
    }

    public function destroy(Request $request, $id)
    {
        $item = $this->config($request)['model']::findOrFail($id);
        $resource = $request->route('resource');

        if ($this->isUsed($resource, $id)) {
            return back()->with('error', 'Data tidak dapat dihapus permanen karena sudah digunakan.');
        }

        try {
            $item->delete();
        } catch (QueryException $exception) {
            return back()->with('error', 'Data tidak dapat dihapus permanen karena sudah digunakan.');
        }

        return back()->with('success', 'Data berhasil dihapus permanen.');
    }

    private function config(Request $request)
    {
        $resource = $request->route('resource');
        abort_unless(isset($this->resources[$resource]), 404);
        return $this->resources[$resource];
    }

    private function validateData(Request $request, $resource, $id = null)
    {
        $rules = [
            'name' => ['required', 'string', 'max:150'],
        ];
        if ($resource === 'kelurahan') {
            $rules['kecamatan_id'] = ['required', 'exists:master_kecamatans,id'];
        }

        $data = $request->validate($rules);
        $normalized = $this->normalize($data['name']);
        $query = $resource === 'kelurahan'
            ? MasterKelurahan::where('kecamatan_id', $data['kecamatan_id'])->where('normalized_name', $normalized)
            : $this->config($request)['model']::where('normalized_name', $normalized);

        if ($id !== null) {
            $query->where('id', '!=', $id);
        }

        if ($query->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'name' => 'Nama data sudah digunakan.',
            ]);
        }

        $data['name'] = preg_replace('/\s+/u', ' ', trim($data['name']));
        return $data;
    }

    private function normalize($name)
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $name));
        return function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    }

    private function isUsed($resource, $id)
    {
        $columnsByResource = [
            'kecamatan' => ['kecamatan_id', 'master_kecamatan_id'],
            'kelurahan' => ['kelurahan_id', 'master_kelurahan_id'],
            'jenis-tanaman' => ['jenis_tanaman_id', 'master_jenis_tanaman_id'],
            'satuan' => ['satuan_id', 'master_satuan_id'],
        ];

        foreach ($this->databaseTables() as $table) {
            if (substr($table, 0, 7) === 'sqlite_') {
                continue;
            }

            foreach (Schema::getColumnListing($table) as $column) {
                if (in_array($column, $columnsByResource[$resource], true)
                    && DB::table($table)->where($column, $id)->exists()) {
                    return true;
                }
            }
        }

        return false;
    }

    private function databaseTables()
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            return collect(DB::select("SELECT name FROM sqlite_master WHERE type = 'table'"))
                ->pluck('name')
                ->all();
        }

        if ($driver === 'pgsql') {
            return collect(DB::select("SELECT tablename AS name FROM pg_tables WHERE schemaname = 'public'"))
                ->pluck('name')
                ->all();
        }

        $database = DB::getDatabaseName();
        return collect(DB::select(
            'SELECT table_name AS name FROM information_schema.tables WHERE table_schema = ?',
            [$database]
        ))->pluck('name')->all();
    }
}
