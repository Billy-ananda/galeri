<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Album; // 1. TAMBAHKAN INI (Import Model Album)

class DashboardController extends Controller
{
    public function index()
    {
        // 2. Ambil data foto beserta relasi likes-nya
        $foto = Foto::with('likes')->get();

        // 3. AMBIL DATA ALBUM agar form upload bisa menampilkan pilihan album
        $album = Album::all(); 

        // 4. MASUKKAN 'album' ke dalam compact
        return view('dashboard', compact('foto', 'album'));
    }
}