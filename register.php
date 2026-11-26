<?php // app/Views/auth/register.php ?>
<div class="card auth-box">
  <h1 style="margin-top:0;">Register</h1>
  <p class="muted" style="margin-top:0;">Buat akun kreator baru untuk mulai mencatat log.</p>
  <?php if (!empty($error)): ?>
    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form action="register" method="POST">
    <div class="form-group">
      <label for="name">Nama Lengkap</label>
      <input id="name" type="text" name="name" required>
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="password">Password (minimal 6 karakter)</label>
      <input id="password" type="password" name="password" minlength="6" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;">Daftar</button>
  </form>
  <p class="muted" style="margin-bottom:0;margin-top:14px;">Sudah punya akun? <a href="login" style="color:var(--rust);font-weight:700;">Login</a></p>
</div>