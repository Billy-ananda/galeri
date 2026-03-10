<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function like($id)
    {
        Like::create([
            'UserID' => Auth::user()->UserID,
            'FotoID' => $id
        ]);

        return back();
    }
}
