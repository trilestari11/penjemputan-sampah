<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuktiPenjemputanRequest;
use App\Models\BuktiPenjemputan;
use App\Models\Penjemputan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiPenjemputanController extends Controller
{
    public function store(BuktiPenjemputanRequest $request, Penjemputan $penjemputan)
    {
        $file = $request->file('foto');
        $path = $file->store('bukti','public');

        $bukti = BuktiPenjemputan::create([
            'penjemputan_id' => $penjemputan->id,
            'foto' => $path,
            'catatan' => $request->input('catatan'),
        ]);

        // optionally update status to 'dijemput' or 'selesai' handled elsewhere

        return back()->with('success','Bukti penjemputan disimpan');
    }
}
