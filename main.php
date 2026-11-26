<?php
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseHref = rtrim($scriptDir, '/') . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="<?= htmlspecialchars($baseHref, ENT_QUOTES, 'UTF-8') ?>">
  <title>FolioLog — Vintage Creative Journal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f6efe2;
      --bg-dot: #dfd3be;
      --surface: #fffdf8;
      --surface-warm: #fbf3e4;
      --ink: #241d18;
      --muted: #6f6256;
      --border: #dfd3be;
      --border-strong: #3a2e25;
      --rust: #c4512d;
      --rust-hover: #a83f1f;
      --mustard: #d89b28;
      --sage: #3c6e5c;
      --danger-bg: #fdeae6;
      --danger-text: #9e2a1c;
      --ease: cubic-bezier(0.22, 1, 0.36, 1);
      --shadow-card: 0 10px 26px rgba(36, 29, 24, 0.07);
      --shadow-hover: 0 16px 34px rgba(36, 29, 24, 0.12);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: "Plus Jakarta Sans", system-ui, sans-serif;
      background-color: var(--bg);
      background-image: radial-gradient(var(--bg-dot) 1.1px, transparent 1.1px);
      background-size: 20px 20px;
      color: var(--ink);
      line-height: 1.6;
    }

    h1, h2, h3 {
      font-family: "Fraunces", Georgia, serif;
      letter-spacing: -0.02em;
      color: var(--ink);
    }

    a { color: inherit; text-decoration: none; }

    @keyframes riseFade {
      from { opacity: 0; transform: translateY(14px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes floatSoft {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-4px); }
    }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 20;
      background: rgba(255, 253, 248, 0.92);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--border);
    }

    .topbar-inner {
      max-width: 1040px;
      margin: 0 auto;
      padding: 14px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .brand {
      font-family: "Fraunces", Georgia, serif;
      font-size: 1.3rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 5px 12px;
      border-radius: 999px;
      background: var(--surface-warm);
      border: 1px solid var(--border-strong);
      transition: transform 0.25s var(--ease), background 0.25s var(--ease);
    }

    .brand::before {
      content: "";
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: var(--rust);
    }

    .brand:hover { transform: translateY(-1px) rotate(-1deg); background: #f5e6c8; }

    .nav-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .user-pill {
      font-family: "Space Mono", monospace;
      font-size: 0.76rem;
      color: var(--muted);
      background: var(--surface-warm);
      padding: 6px 12px;
      border-radius: 999px;
      border: 1px solid var(--border);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 9px 15px;
      border-radius: 10px;
      border: 1px solid var(--border-strong);
      background: var(--surface);
      color: var(--ink);
      font-family: inherit;
      font-size: 0.86rem;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.22s var(--ease), box-shadow 0.22s var(--ease), background 0.22s var(--ease);
    }

    .btn:hover { transform: translateY(-2px); background: var(--surface-warm); box-shadow: 0 6px 14px rgba(36, 29, 24, 0.08); }
    .btn:active { transform: translateY(0) scale(0.98); }
    .btn-primary { background: var(--rust); border-color: var(--rust); color: #fffdf8; }
    .btn-primary:hover { background: var(--rust-hover); border-color: var(--rust-hover); }
    .btn-danger { background: var(--danger-bg); border-color: #f3c2b8; color: var(--danger-text); padding: 6px 11px; font-size: 0.78rem; }

    .container {
      max-width: 1040px;
      margin: 0 auto;
      padding: 28px 20px 56px;
      animation: riseFade 0.55s var(--ease) both;
    }

    .card {
      position: relative;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 22px;
      box-shadow: var(--shadow-card);
      transition: transform 0.28s var(--ease), box-shadow 0.28s var(--ease), border-color 0.28s var(--ease);
    }

    .card:hover { transform: translateY(-3px); box-shadow: var(--shadow-hover); border-color: #cbb99b; }

    .hero {
      display: grid;
      grid-template-columns: 1.35fr 0.65fr;
      gap: 24px;
      align-items: center;
      padding: 34px;
      margin-bottom: 24px;
      background: linear-gradient(135deg, #fffdf8 0%, #fbf1de 100%);
    }

    .hero h1 { margin: 12px 0 12px; font-size: 2rem; line-height: 1.18; }
    .hero p { margin: 0 0 22px; color: var(--muted); }

    .hero-side {
      background: var(--surface);
      border: 1px dashed var(--border-strong);
      border-radius: 14px;
      padding: 18px;
      animation: floatSoft 4.5s ease-in-out infinite;
    }

    .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 24px; }
    .entries-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 20px; }

    .entry-img {
      width: 100%;
      aspect-ratio: 16 / 10;
      object-fit: cover;
      border-radius: 10px;
      margin: 12px 0;
      border: 1px solid var(--border);
      filter: sepia(14%) contrast(1.02);
      transition: transform 0.35s var(--ease), filter 0.35s var(--ease);
    }

    .card:hover .entry-img { transform: scale(1.02); filter: sepia(4%) contrast(1.04); }

    .badge {
      display: inline-block;
      font-family: "Space Mono", monospace;
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      padding: 4px 10px;
      border-radius: 999px;
      background: #e9f2ee;
      color: var(--sage);
      border: 1px solid #c5ddd3;
      transition: transform 0.2s var(--ease);
    }

    .card:hover .badge { transform: rotate(-2deg); }

    .muted { font-family: "Space Mono", monospace; color: var(--muted); font-size: 0.78rem; }
    p.muted, div.muted { font-family: "Plus Jakarta Sans", system-ui, sans-serif; font-size: 0.9rem; }

    .filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; }
    .chip {
      padding: 7px 14px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--ink);
      font-size: 0.82rem;
      transition: all 0.2s var(--ease);
    }

    .chip:hover { transform: translateY(-1px); border-color: var(--border-strong); background: var(--surface-warm); }
    .chip.active { background: var(--mustard); border-color: var(--border-strong); color: var(--ink); font-weight: 700; }

    .auth-box { max-width: 420px; margin: 20px auto; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 6px; }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #cfc2ad;
      border-radius: 10px;
      background: #fffdf9;
      color: var(--ink);
      font-family: inherit;
      font-size: 0.92rem;
      transition: border-color 0.2s var(--ease), box-shadow 0.2s var(--ease), background 0.2s var(--ease);
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--rust);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(196, 81, 45, 0.14);
    }

    .alert-error {
      background: var(--danger-bg);
      border: 1px solid #f3c2b8;
      color: var(--danger-text);
      padding: 11px 14px;
      border-radius: 10px;
      margin-bottom: 14px;
      font-size: 0.86rem;
    }

    .table-wrap {
      overflow-x: auto;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      box-shadow: var(--shadow-card);
      margin-bottom: 24px;
    }

    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #efe7d8; font-size: 0.88rem; }
    th {
      background: var(--surface-warm);
      color: var(--muted);
      font-family: "Space Mono", monospace;
      font-size: 0.74rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    tbody tr { transition: background 0.18s var(--ease); }
    tbody tr:hover { background: #fcf7ed; }

    @media (max-width: 720px) {
      .hero { grid-template-columns: 1fr; padding: 24px; }
      .hero h1 { font-size: 1.6rem; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a href="./" class="brand">FolioLog</a>
      <nav class="nav-actions">
        <?php if (!empty($currentUser)): ?>
          <span class="user-pill"><?= htmlspecialchars($currentUser['name']) ?> · <?= htmlspecialchars($currentUser['role']) ?></span>
          <?php if ($currentUser['role'] === 'admin'): ?>
            <a href="./admin/dashboard" class="btn">Dashboard Admin</a>
          <?php else: ?>
            <a href="./user/dashboard" class="btn">Dashboard User</a>
            <a href="./journal/create" class="btn btn-primary">+ Log Baru</a>
          <?php endif; ?>
          <form action="./logout" method="POST" style="display:inline;">
            <button type="submit" class="btn">Logout</button>
          </form>
        <?php else: ?>
          <a href="./login" class="btn">Login</a>
          <a href="./register" class="btn btn-primary">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">
    <?= $content ?>
  </main>
</body>
</html>