<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';
    protected $primaryKey = 'id_anggota';
    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
        'email',
    ];

    public function arisan()
    {
        return $this->hasMany(Arisan::class, 'lokasi', 'id_anggota');
    }
}