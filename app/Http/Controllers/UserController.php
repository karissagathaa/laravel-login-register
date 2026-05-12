<?php

namespace App\Http\Controllers;

use App\Models\User; // Penting: Hubungkan ke Model User
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua data dari tabel users
        $users = User::all();

        // Kirim data ke view (folder users file index)
        return view('users.index', compact('users'));
    }
}