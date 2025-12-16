<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function editProfile()
    {
        $user = auth()->user();
        $warga = $user->warga;
        return view('warga.profile', compact('warga'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user = auth()->user();
        $user->update(['name' => $request->input('name')]);
        $warga = $user->warga ?? Warga::create(['user_id' => $user->id]);
        $warga->update($request->only('alamat','no_hp'));

        return back()->with('success','Profil diperbarui');
    }
}
