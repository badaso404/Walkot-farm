<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterJenisTanaman extends Model
{
    protected $table = 'master_jenis_tanaman';
    protected $fillable = ['name', 'normalized_name', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function setNameAttribute($value)
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $value));
        $this->attributes['name'] = $name;
        $this->attributes['normalized_name'] = function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    }
}
