<h2>Tambah Album</h2>

<form method="POST" action="/album/store">
@csrf

Nama Album
<br>
<input type="text" name="NamaAlbum">
<br><br>

Deskripsi
<br>
<textarea name="Deskripsi"></textarea>

<br><br>

<button type="submit">Simpan</button>

</form>