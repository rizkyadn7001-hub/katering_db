<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    // GET /api/users
    public function index()
    {
        $users = DB::table('users')->get();

        return response()->json([
            'message' => 'Data users berhasil diambil',
            'data' => $users
        ]);
    }

    // POST /api/users
    public function store(Request $request)
    {
        DB::table('users')->insert([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role
        ]);

        return response()->json([
            'message' => 'User berhasil ditambahkan'
        ], 201);
    }
}

