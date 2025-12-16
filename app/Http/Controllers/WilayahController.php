<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index()
    {
        $items = Wilayah::paginate(15);
        return view('admin.wilayah.index', compact('items'));
    }

    public function create()
    {
        return view('admin.wilayah.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_wilayah' => 'required|string|max:255']);
        Wilayah::create($request->only('nama_wilayah'));
        return redirect()->route('admin.wilayah.index')->with('success', 'Wilayah dibuat');
    }

    public function edit(Wilayah $wilayah)
    {
        return view('admin.wilayah.edit', compact('wilayah'));
    }

    public function update(Request $request, Wilayah $wilayah)
    {
        $request->validate(['nama_wilayah' => 'required|string|max:255']);
        $wilayah->update($request->only('nama_wilayah'));
        return redirect()->route('admin.wilayah.index')->with('success', 'Wilayah diperbarui');
    }

    public function destroy(Wilayah $wilayah)
    {
        $wilayah->delete();
        return back()->with('success', 'Wilayah dihapus');
    }
}
