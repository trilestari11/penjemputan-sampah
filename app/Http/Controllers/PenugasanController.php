<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenugasanRequest;
use App\Models\Penugasan;
use App\Models\Penjemputan;
use App\Models\Petugas;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    public function index()
    {
        $items = Penugasan::with(['penjemputan.warga.user','petugas.user'])->paginate(20);
        return view('admin.penugasan.index', compact('items'));
    }

    public function create(Request $request)
    {
        $penjemputanId = $request->query('penjemputan_id');
        $penjemputans = Penjemputan::where('status','menunggu')->get();
        $petugas = Petugas::all();
        $selectedPenjemputan = null;
        if ($penjemputanId) {
            $selectedPenjemputan = Penjemputan::find($penjemputanId);
        }
        return view('admin.penugasan.create', compact('penjemputans','petugas','selectedPenjemputan'));
    }

    public function store(PenugasanRequest $request)
    {
        $data = $request->validated();
        // ensure single assignment
        if (Penugasan::where('penjemputan_id', $data['penjemputan_id'])->exists()) {
            return back()->withErrors('Penjemputan sudah ditugaskan');
        }

        $penugasan = Penugasan::create($data);
        // update status
        $pj = Penjemputan::find($data['penjemputan_id']);
        $pj->status = 'dijadwalkan';
        $pj->save();

        return redirect()->route('admin.penugasan.index')->with('success','Penugasan dibuat');
    }

    public function show(Penugasan $penugasan)
    {
        $penugasan->load(['penjemputan','petugas.user']);
        return view('admin.penugasan.show', compact('penugasan'));
    }
}
