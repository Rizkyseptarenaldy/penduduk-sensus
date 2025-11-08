<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login — Sistem Sensus</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --card-bg: rgba(255, 255, 255, 0.15);
      --card-border: rgba(255, 255, 255, 0.2);
      --accent-1: #06b6d4;
      --accent-2: #2563eb;
      --muted: rgba(255, 255, 255, 0.9);
    }

    * { box-sizing: border-box; }

    html, body {
      height: 100%;
      margin: 0;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: url("<?= base_url('assets/img/bg-login.jpg') ?>") center/cover no-repeat fixed;
      display: flex;
      align-items: center;
      justify-content: center;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      color: #fff;
    }

    .bg-overlay {
      position: fixed;
      inset: 0;
      background: linear-gradient(180deg, rgba(2,6,23,0.4), rgba(2,6,23,0.35));
      z-index: 0;
    }

    .card {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 400px;
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: 16px;
      padding: 36px 30px;
      box-shadow: 0 10px 40px rgba(2,6,23,0.45);
      backdrop-filter: blur(10px);
      animation: fadeIn .5s ease;
    }

     @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      text-align: center;
      margin: 0 0 10px;
      font-size: 22px;
      color: var(--muted);
      font-weight: 700;
    }


     .sub {
      text-align: center;
      color: rgba(255,255,255,0.8);
      font-size: 13px;
      margin-bottom: 20px;
    }

    .field {
      position: relative;
      margin-bottom: 16px;
    }

    .field input {
      width: 100%;
      padding: 12px 42px;
      border: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.95);
      color: #111;
      font-size: 14px;
      outline: none;
      transition: box-shadow 0.2s ease;
    }


     .field input:focus {
      box-shadow: 0 0 0 3px rgba(37,99,235,0.25);
    }

    .field .icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #2563eb;
    }

    .field .control {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      cursor: pointer;
      color: #333;
    }

     .row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 13px;
      margin: 6px 0 12px;
    }

    .checkbox {
      display: flex;
      align-items: center;
      gap: 6px;
      color: rgba(255,255,255,0.9);
    }

     .checkbox input {
      width: 16px;
      height: 16px;
      accent-color: var(--accent-2);
    }

    .forgot a {
      color: rgba(255,255,255,0.85);
      text-decoration: none;
    }

    .forgot a:hover {
      text-decoration: underline;
    }

     .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(37,99,235,0.25);
    }

     .watermark {
      margin-top: 16px;
      font-size: 12px;
      color: rgba(255,255,255,0.65);
      text-align: center;
    }
  </style>
</head>

<body>
  <div class="bg-overlay"></div>

  <div class="card">
    <h2>🔒 Login Sistem Sensus</h2>
    <div class="sub">Masuk menggunakan akun petugas atau admin</div>

    <?php if (session()->getFlashdata('msg')): ?>
      <div style="background:rgba(80, 255, 100, 0.24);padding:10px;border-radius:8px;margin-bottom:12px;color:#fff">
        <?= session()->getFlashdata('msg') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('login') ?>" method="post" autocomplete="on" onsubmit="return disableButton(this)">
      <div class="field">
        <div class="icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
        </div>
        <input type="text" name="username" placeholder="Nama pengguna" required>
      </div>

       <div class="field">
        <div class="icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
        </div>
        <input type="password" id="password" name="password" placeholder="Kata sandi" required>
        <button type="button" class="control" onclick="togglePass()" title="Tampilkan sandi">
          <svg id="eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </button>
      </div>

       <div class="row">
        <label class="checkbox"><input type="checkbox" name="remember"> Ingat saya</label>
        <div class="forgot"><a href="#">Lupa sandi?</a></div>
      </div>

      <button type="submit" class="btn">Masuk ke Halaman</button>
    </form>

    <div class="watermark">© <?= date('Y') ?> • Sistem Sensus Indonesia</div>
  </div>


  <script>
    function togglePass() {
      const p = document.getElementById('password');
      const eye = document.getElementById('eye');
      if (p.type === 'password') {
        p.type = 'text';
        eye.innerHTML = '<path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-6 0-10-7-10-7a21.44 21.44 0 0 1 5.06-4.94"/><path d="M1 1l22 22"/>';
      } else {
        p.type = 'password';
        eye.innerHTML = '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
      }
    }

     function disableButton(form) {
      const btn = form.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
      return true;
    }
  </script>
</body>
</html>