<h1>Upload Foto</h1>

<form action="/foto/upload" method="POST" enctype="multipart/form-data">

@csrf

Judul Foto
<br>
<input type="text" name="judul">

<br><br>

Deskripsi
<br>
<textarea name="deskripsi"></textarea>

<br><br>

Pilih Album
<br>

<select name="album">

<option value="">-- Pilih Album --</option>

@foreach($album as $a)

<option value="{{$a->AlbumID}}">
{{$a->NamaAlbum}}
</option>

@endforeach

</select>

<br><br>

Upload Foto
<br>
<input type="file" name="foto">

<br><br>

<button type="submit">Upload</button>

</form>