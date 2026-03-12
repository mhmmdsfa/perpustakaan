<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index() {
        // Menampilkan semua user yang memiliki role peminjam
        $users = User::where('role', 'peminjam')->orderBy('created_at', 'desc')->get();
        return view('user.index', compact('users'));
    }
}