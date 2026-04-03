<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilKuis extends Model
{
    use HasFactory;

    protected $table = 'hasil_kuis';

    protected $fillable = [
        'user_id',
        'kuis_id',
        'skor',
        'benar',
        'salah',
        'kosong'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function kuis()
    {
        return $this->belongsTo(Kuis::class);
    }
}
