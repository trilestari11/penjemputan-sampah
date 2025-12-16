<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penugasan extends Model
{
    use HasFactory;

    protected $table = 'penugasan';

    protected $fillable = [
        'penjemputan_id',
        'petugas_id',
        'tanggal_tugas',
    ];

    public function penjemputan()
    {
        return $this->belongsTo(Penjemputan::class);
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class);
    }
}
