<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komentar;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function store(Request $request,$id)
    {
        Komentar::create([
            'UserID'=>Auth::user()->UserID,
            'FotoID'=>$id,
            'isi'=>$request->komentar
        ]);

        return back();
    }
}
