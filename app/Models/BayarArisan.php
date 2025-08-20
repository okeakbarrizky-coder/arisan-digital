<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BayarArisan extends Model
{
    protected $table = 'bayar_arisan';
    protected $primaryKey = 'id_bayar';
    public $timestamps = false;

    protected $fillable = [
        'arisan_id', 
        'nama_lengkap',
        'nominal_bayar', 
        'created_at'
    ];

    // Tambahkan ini untuk casting created_at
    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function arisan()
    {
        return $this->belongsTo(Arisan::class, 'arisan_id', 'id_arisan');
    }
}