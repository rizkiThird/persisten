<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MinatBakatSoal extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = ['kategori_name', 'text'];

    public function kategori()
    {
        return $this->belongsTo(MinatBakatKategori::class, 'kategori_name', 'name');
    }
}
