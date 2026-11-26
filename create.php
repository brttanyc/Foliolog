<h1>Tambah Log Baru</h1>
<form action="./journal/store" method="POST" enctype="multipart/form-data" class="card auth-box" style="max-width:640px;">
  <div class="form-group">
    <label for="media_type">Medium</label>
    <select name="media_type" id="media_type" onchange="toggleFields()">
      <option value="film">Film</option>
      <option value="book">Buku</option>
      <option value="article">Artikel</option>
      <option value="music">Lagu</option>
      <option value="photo">Fotografi</option>
      <option value="video">Vlog &amp; Videografi</option>
      <option value="drawing">Menggambar</option>
    </select>
  </div>

  <div class="form-group">
    <label for="title">Judul</label>
    <input id="title" type="text" name="title" required>
  </div>

  <div class="form-group">
    <label for="mood">Mood</label>
    <input id="mood" type="text" name="mood" placeholder="Tenang, Melankolis, Penuh Ide...">
  </div>

  <div class="form-group">
    <label for="linked_entry_id">Hubungkan ke Log Sebelumnya (Opsional)</label>
    <select id="linked_entry_id" name="linked_entry_id">
      <option value="">-- Tidak ada --</option>
      <?php foreach ($myEntries as $item): ?>
        <option value="<?= (int) $item->id ?>">[<?= htmlspecialchars($item->getMediaBadge()) ?>] <?= htmlspecialchars($item->title) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="form-group">
    <label for="media_file">Gambar / Thumbnail (Opsional)</label>
    <input id="media_file" type="file" name="media_file" accept="image/*">
  </div>

  <div class="form-group" data-for="film">
    <label>Detail Film</label>
    <input type="text" name="meta[director]" placeholder="Sutradara" style="margin-bottom:8px;">
    <input type="text" name="meta[timestamp]" placeholder="Timestamp / Scene">
  </div>

  <div class="form-group" data-for="book">
    <label>Detail Buku</label>
    <input type="text" name="meta[author]" placeholder="Penulis" style="margin-bottom:8px;">
    <input type="text" name="meta[page]" placeholder="Halaman / Bab" style="margin-bottom:8px;">
    <input type="text" name="meta[quote]" placeholder="Kutipan favorit">
  </div>

  <div class="form-group" data-for="article">
    <label>Detail Artikel</label>
    <input type="text" name="meta[source]" placeholder="Sumber / Publikasi" style="margin-bottom:8px;">
    <input type="url" name="meta[url]" placeholder="https://...">
  </div>

  <div class="form-group" data-for="music">
    <label>Detail Lagu</label>
    <input type="text" name="meta[artist]" placeholder="Artis / Musisi" style="margin-bottom:8px;">
    <input type="text" name="meta[link]" placeholder="Link Spotify / YouTube">
  </div>

  <div class="form-group" data-for="photo">
    <label>Detail Fotografi</label>
    <input type="text" name="meta[gear]" placeholder="Kamera / Lensa" style="margin-bottom:8px;">
    <input type="text" name="meta[location]" placeholder="Lokasi">
  </div>

  <div class="form-group" data-for="video">
    <label>Detail Vlog &amp; Videografi</label>
    <input type="text" name="meta[format]" placeholder="Format (Vlog / Videografi / B-Roll)" style="margin-bottom:8px;">
    <input type="text" name="meta[url]" placeholder="Link Video">
  </div>

  <div class="form-group" data-for="drawing">
    <label>Detail Menggambar</label>
    <input type="text" name="meta[tools]" placeholder="Tools (Digital / Cat Air / Pixel Art)" style="margin-bottom:8px;">
    <input type="text" name="meta[stage]" placeholder="Tahap (Sketch / WIP / Final)">
  </div>

  <div class="form-group">
    <label for="reflection">Refleksi</label>
    <textarea id="reflection" name="reflection" rows="4" required></textarea>
  </div>

  <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Log</button>
</form>

<script>
function toggleFields() {
  const t = document.getElementById('media_type').value;
  document.querySelectorAll('[data-for]').forEach(el => {
    el.style.display = el.getAttribute('data-for') === t ? 'block' : 'none';
  });
}
toggleFields();
</script>