<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuktiPenjemputan extends Model
{
    use HasFactory;

    protected $table = 'bukti_penjemputan';

    protected $fillable = ['penjemputan_id', 'foto', 'catatan'];

    public function penjemputan()
    {
        return $this->belongsTo(Penjemputan::class);
    }
}
