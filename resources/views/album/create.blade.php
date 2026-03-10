<h1>Buat Album</h1>

<form action="/album/store" method="POST">
@csrf

Nama Album
<br>
<input type="text" name="nama">

<br><br>

Deskripsi
<br>
<textarea name="deskripsi"></textarea>

<br><br>

<button type="submit">Simpan</button>

</form>