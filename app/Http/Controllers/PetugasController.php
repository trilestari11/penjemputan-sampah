<?php

namespace App\Http\Controllers;

use App\Models\Penugasan;
use App\Models\Penjemputan;
use App\Models\BuktiPenjemputan;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $petugas = $user->petugas;
        
        $tugas = Penugasan::with('penjemputan.warga.user', 'penjemputan.wilayah')
            ->where('petugas_id', $petugas->id)
            ->whereIn('penjemputan_id', function($query) {
                $query->select('id')->from('penjemputan')
                    ->whereIn('status', ['dijadwalkan', 'dijemput']);
            })
            ->get();
        
        $totalTugas = Penugasan::where('petugas_id', $petugas->id)->count();
        $tugasTertunda = Penugasan::where('petugas_id', $petugas->id)
            ->whereIn('penjemputan_id', function($query) {
                $query->select('id')->from('penjemputan')
                    ->where('status', 'dijadwalkan');
            })
            ->count();
        $tugasSelesai = Penugasan::where('petugas_id', $petugas->id)
            ->whereIn('penjemputan_id', function($query) {
                $query->select('id')->from('penjemputan')
                    ->where('status', 'selesai');
            })
            ->count();

        return view('petugas.dashboard', compact('tugas', 'totalTugas', 'tugasTertunda', 'tugasSelesai'));
    }

    public function detail(Penjemputan $penjemputan)
    {
        return view('petugas.detail', compact('penjemputan'));
    }

    public function updateStatus(Request $request, Penjemputan $penjemputan)
    {
        $request->validate(['status' => 'required|in:dijadwalkan,selesai']);
        $penjemputan->status = $request->input('status');
        $penjemputan->save();
        return back()->with('success','Status diperbarui');
    }

    public function history()
    {
        $petugas = auth()->user()->petugas;
        $tugas = Penugasan::with('penjemputan.warga.user', 'penjemputan.wilayah', 'penjemputan.jenisSampah')
            ->where('petugas_id', $petugas->id)
            ->whereIn('penjemputan_id', function($query) {
                $query->select('id')->from('penjemputan')
                    ->where('status', 'selesai');
            })
            ->paginate(20);
        return view('petugas.history', compact('tugas'));
    }
}
