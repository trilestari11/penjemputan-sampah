<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $items = JenisSampah::paginate(15);
        return view('admin.jenis_sampah.index', compact('items'));
    }

    public function create()
    {
        return view('admin.jenis_sampah.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_jenis' => 'required|string|max:255']);
        JenisSampah::create($request->only('nama_jenis'));
        return redirect()->route('admin.jenis_sampah.index')->with('success', 'Jenis sampah dibuat');
    }

    public function edit(JenisSampah $jenis_sampah)
    {
        return view('admin.jenis_sampah.edit', compact('jenis_sampah'));
    }

    public function update(Request $request, JenisSampah $jenis_sampah)
    {
        $request->validate(['nama_jenis' => 'required|string|max:255']);
        $jenis_sampah->update($request->only('nama_jenis'));
        return redirect()->route('admin.jenis_sampah.index')->with('success', 'Jenis sampah diperbarui');
    }

    public function destroy(JenisSampah $jenis_sampah)
    {
        $jenis_sampah->delete();
        return back()->with('success', 'Jenis sampah dihapus');
    }
}
