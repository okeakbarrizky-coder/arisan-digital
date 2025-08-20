<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arisan extends Model
{
    use HasFactory;

    protected $table = 'arisan';
    protected $primaryKey = 'id_arisan';
    public $timestamps = false; // Tambahkan ini untuk menonaktifkan timestamps
    
    protected $fillable = [
        'waktu_mulai',
        'waktu_selesai',
        'nama_agenda',
        'deskripsi',
        'status',
        'tanggal',
    ];
}