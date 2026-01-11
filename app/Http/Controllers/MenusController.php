<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenusController extends Controller
{
    // GET /api/menus
    public function index()
    {
        $menus = DB::table('menus')->get();

        return response()->json([
            'message' => 'Data menu berhasil diambil',
            'data' => $menus
        ]);
    }

    // POST /api/menus
    public function store(Request $request)
    {
        DB::table('menus')->insert([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan'
        ], 201);
    }
}

