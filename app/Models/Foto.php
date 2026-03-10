<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{

protected $table = 'foto';

protected $primaryKey = 'FotoID';

public $timestamps = false;

protected $fillable = [
'JudulFoto',
'DeskripsiFoto',
'TanggalUnggah',
'LokasiFile',
'AlbumID',
'UserID'
];

public function likes()
{
    return $this->hasMany(Like::class, 'FotoID');
}

public function komentar(){

return $this->hasMany(Komentar::class,'FotoID');

}

}