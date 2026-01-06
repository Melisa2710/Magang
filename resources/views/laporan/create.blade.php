<form method="POST" action="/laporan">
@csrf
<input type="date" name="tanggal">
<input type="text" name="lokasi" placeholder="Lokasi">
<input type="text" name="jenis_pekerjaan">
<textarea name="deskripsi"></textarea>
<select name="status">
  <option value="selesai">Selesai</option>
  <option value="pending">Pending</option>
</select>
<button type="submit">Kirim</button>
</form>
