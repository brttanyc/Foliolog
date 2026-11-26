<?php // app/Views/auth/login.php ?>
<div class="card auth-box">
  <h1 style="margin-top:0;">Login</h1>
  <p class="muted" style="margin-top:0;">Masuk untuk mengakses dashboard FolioLog.</p>
  <?php if (!empty($error)): ?>
    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form action="login" method="POST">
    <div class="form-group">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input id="password" type="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
  </form>
  <p class="muted" style="margin-bottom:0;margin-top:14px;">Belum punya akun? <a href="register" style="color:var(--rust);font-weight:700;">Register</a></p>
</div>