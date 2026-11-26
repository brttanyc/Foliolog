<h1 style="margin-top:0;">Dashboard Admin</h1>

<div class="grid-3">
  <div class="card">
    <div class="muted">Total Pengguna</div>
    <div style="font-size:1.6rem;font-weight:700;margin-top:4px;"><?= count($users) ?></div>
  </div>
  <div class="card">
    <div class="muted">Total Seluruh Log</div>
    <div style="font-size:1.6rem;font-weight:700;margin-top:4px;"><?= count($entries) ?></div>
  </div>
</div>

<h2>Daftar Pengguna</h2>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>Terdaftar</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= (int) $u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['role']) ?></td>
          <td><?= htmlspecialchars($u['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<h2>Moderasi Seluruh Log</h2>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Kreator</th>
        <th>Medium</th>
        <th>Judul</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($entries as $e): ?>
        <tr>
          <td><?= (int) $e['id'] ?></td>
          <td><?= htmlspecialchars($e['author_name']) ?></td>
          <td><?= htmlspecialchars($e['media_type']) ?></td>
          <td><?= htmlspecialchars($e['title']) ?></td>
          <td>
            <form action="admin/entry/delete" method="POST" style="display:inline;" onsubmit="return confirm('Hapus entri ini?');">
              <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
              <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>