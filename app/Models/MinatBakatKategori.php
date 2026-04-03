<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MinatBakatKategori extends Model
{
    use SoftDeletes;
    protected $table = 'minatbakat_kategori';
    protected $fillable = ['name', 'description', 'soal', 'color'];

    public function soals()
    {
        return $this->hasMany(MinatBakatSoal::class, 'kategori_name', 'name');
    }
}
