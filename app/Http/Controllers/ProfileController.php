<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Menampilkan halaman edit profil
    public function edit()
    {
        return view('profile.edit'); // Pastikan Anda sudah membuat view 'profile.edit'
    }

    // Update profil pengguna
    public function update(Request $request)
    {

        $user = auth()->user(); // Ambil data pengguna yang sedang login

        // Validasi input
        // Validasi data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'nomor_telepon' => 'nullable|string|max:15',
            'alamat' => 'nullable|string|max:255',
            'password_lama' => 'nullable|string',
            'password_baru' => 'nullable|string|min:6|confirmed',
        ]);


        // Perbarui data profil
        $user->name = $request->name;
        $user->email = $request->email;
        $user->nomor_telepon = $request->nomor_telepon;
        $user->alamat = $request->alamat;

        // Periksa dan ubah password jika diperlukan
        if (!empty($validatedData['password_lama']) && !empty($validatedData['password_baru'])) {
            if (Hash::check($validatedData['password_lama'], $user->password)) {
                $user->password = Hash::make($validatedData['password_baru']);
            } else {
                return redirect()->back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
            }
        }

        // Simpan perubahan
        $user->save();

        return redirect()->route('dashboard.index')->with('success', 'Profil berhasil diperbarui.');
    }
}
