<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua data pengguna
        $users = User::all();

        // Kirim data pengguna ke view
        return view('admin.customer.index', compact('users')); // Sesuaikan dengan nama view Anda
    }
}
