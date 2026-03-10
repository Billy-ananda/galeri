<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AlbumController extends Controller
{

public function index()
{
    // Mengambil data album (sesuai query yang terlihat di error log Anda)
    $albums = Album::where('UserID', auth()->user()->UserID)->get();

    // Pastikan variabel $albums dikirim ke view menggunakan compact
    return view('album.index', compact('albums'));
}

public function create(){
return view('album.create');
}

public function store(Request $request){

Album::create([
'UserID'=>Auth::user()->UserID,
'NamaAlbum'=>$request->nama,
'Deskripsi'=>$request->deskripsi,
'TanggalDibuat'=>now()
]);

return redirect('/album');

}

public function delete($id){

Album::where('AlbumID',$id)->delete();

return back();

}

}