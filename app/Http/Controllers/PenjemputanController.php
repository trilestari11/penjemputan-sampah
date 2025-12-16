<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenjemputanRequest;
use App\Models\Penjemputan;
use App\Models\Wilayah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class PenjemputanController extends Controller
{
    public function index()
    {
        $items = Penjemputan::with(['warga.user','wilayah','jenisSampah','penugasan.petugas'])->paginate(20);
        return view('penjemputan.index', compact('items'));
    }

    public function create()
    {
        $wilayah = Wilayah::all();
        $jenis = JenisSampah::all();
        return view('penjemputan.create', compact('wilayah','jenis'));
    }

    public function store(PenjemputanRequest $request)
    {
        $data = $request->validated();
        $data['warga_id'] = auth()->user()->warga->id ?? null;
        $penjemputan = Penjemputan::create($data);
        return redirect()->route('penjemputan.index')->with('success','Permintaan penjemputan dibuat');
    }

    public function show(Penjemputan $penjemputan)
    {
        $penjemputan->load(['warga.user','wilayah','jenisSampah','penugasan','bukti']);
        return view('penjemputan.show', compact('penjemputan'));
    }

    public function edit(Penjemputan $penjemputan)
    {
        $wilayah = Wilayah::all();
        $jenis = JenisSampah::all();
        return view('penjemputan.edit', compact('penjemputan','wilayah','jenis'));
    }

    public function update(PenjemputanRequest $request, Penjemputan $penjemputan)
    {
        $penjemputan->update($request->validated());
        return redirect()->route('penjemputan.show', $penjemputan)->with('success','Permintaan diperbarui');
    }

    public function destroy(Penjemputan $penjemputan)
    {
        $penjemputan->delete();
        return back()->with('success','Permintaan dihapus');
    }

    public function updateStatus(Request $request, Penjemputan $penjemputan)
    {
        $request->validate(['status' => 'required|in:menunggu,dijadwalkan,dijemput,selesai,batal']);
        $penjemputan->status = $request->input('status');
        $penjemputan->save();
        return back()->with('success','Status diperbarui menjadi: '.$penjemputan->status);
    }
}
