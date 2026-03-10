<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FotoController extends Controller
{
    public function index()
    {

        $album = Album::where('UserID', Auth::user()->UserID)->get();

        $foto = Foto::with(['komentar.user'])->get();

        return view('foto.upload', compact('album', 'foto'));

    }

    public function store(Request $request)
    {

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'album' => 'required',
            'foto' => 'required|image',
        ]);

        $file = $request->file('foto');

        $namaFile = time().'.'.$file->getClientOriginalExtension();

        $file->storeAs('foto', $namaFile, 'public');

        Foto::create([
            'JudulFoto' => $request->judul,
            'DeskripsiFoto' => $request->deskripsi,
            'TanggalUnggah' => now(),
            'LokasiFile' => $namaFile,
            'AlbumID' => $request->album,
            'UserID' => Auth::user()->UserID,
        ]);

        return redirect('/gallery');

    }
}
