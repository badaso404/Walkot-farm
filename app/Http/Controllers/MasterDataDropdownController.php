<?php

namespace App\Http\Controllers;

use App\Models\MasterKecamatan;
use App\Models\MasterKelurahan;
use App\Models\MasterJenisTanaman;
use App\Models\MasterSatuan;
use Illuminate\Http\Request;

class MasterDataDropdownController extends Controller
{
    public function show(Request $request, $resource)
    {
        $models = [
            'kecamatans' => [MasterKecamatan::class, null],
            'kelurahans' => [MasterKelurahan::class, 'kecamatan_id'],
            'jenis-tanaman' => [MasterJenisTanaman::class, null],
            'satuans' => [MasterSatuan::class, null],
        ];

        abort_unless(isset($models[$resource]), 404);
        [$model, $parentColumn] = $models[$resource];
        $query = $model::where('is_active', true);

        if ($resource === 'kelurahans' && $request->filled('kecamatan_id')) {
            $query->where($parentColumn, $request->input('kecamatan_id'));
        }

        return response()->json([
            'data' => $query->orderBy('name')->get(['id', 'name'])->map(function ($item) {
                return ['id' => $item->id, 'name' => $item->name];
            })->values(),
        ]);
    }
}
