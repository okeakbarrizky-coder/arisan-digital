<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemenangArisan extends Model
{
    protected $table = 'pemenang_arisan';
    protected $primaryKey = 'id_pemenang';
    public $timestamps = false;

    protected $fillable = [
        'arisan_id',
        'pemenang_1_nama','pemenang_1_nominal',
        'pemenang_2_nama','pemenang_2_nominal',
        'pemenang_3_nama','pemenang_3_nominal',
        'created_at'
    ];

    protected $casts = [
        'pemenang_1_nominal' => 'decimal:2',
        'pemenang_2_nominal' => 'decimal:2',
        'pemenang_3_nominal' => 'decimal:2',
        'created_at' => 'datetime'
    ];

    public function arisan()
    {
        return $this->belongsTo(Arisan::class, 'arisan_id', 'id_arisan');
    }
}