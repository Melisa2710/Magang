<form method="POST" action="/material">
@csrf
<input type="date" name="tanggal">
<input type="text" name="nama_material">
<input type="number" name="jumlah">
<input type="text" name="gudang">
<textarea name="keterangan"></textarea>
<button type="submit">Simpan</button>
</form>
