<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjemputan extends Model
{
    use HasFactory;

    protected $table = 'penjemputan';

    protected $fillable = [
        'warga_id',
        'wilayah_id',
        'jenis_sampah_id',
        'tanggal_penjemputan',
        'status',
        'catatan',
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }

    public function penugasan()
    {
        return $this->hasOne(Penugasan::class);
    }

    public function bukti()
    {
        return $this->hasMany(BuktiPenjemputan::class);
    }
}
