<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SoalTryout extends Model
{
    use SoftDeletes;
    protected $table = 'soal_tryouts';

    protected $fillable = [
        'category_id',
        'materi_teks',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'opsi_e',
        'jawaban_benar',
        'pembahasan',
        'image_url',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(TryoutCategory::class, 'category_id');
    }
}
