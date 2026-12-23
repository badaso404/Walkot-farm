<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterKecamatan extends Model
{
    protected $table = 'master_kecamatans';
    protected $fillable = ['name', 'normalized_name', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function kelurahans()
    {
        return $this->hasMany(MasterKelurahan::class, 'kecamatan_id');
    }

    public function setNameAttribute($value)
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $value));
        $this->attributes['name'] = $name;
        $this->attributes['normalized_name'] = function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    }
}
