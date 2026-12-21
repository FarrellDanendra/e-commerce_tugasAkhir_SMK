<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;  // Pastikan sudah mengimpor model User
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function __construct()
    {
        $this->middleware('auth'); // Memastikan user login
        $this->middleware('admin'); // Memastikan hanya admin yang bisa mengakses
    }
    public function index()
    {
        // Ambil semua data pengguna dari tabel 'users'
        $users = User::all();

        // Kirim data pengguna ke view admin.customer.index
        return view('admin.customer.index', compact('users'));  // Pastikan nama view sesuai dengan yang Anda buat
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.customer.index')->with('success', 'Pelanggan berhasil dihapus');
    }

}
