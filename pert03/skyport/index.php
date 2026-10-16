<?php
require __DIR__ . '/_lib.php';

if (!empty($_SESSION['user'])) { header('Location: dashboard.php'); exit; }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    list($code, $data) = api_post('/auth/login', [
        'username' => trim($_POST['username'] ?? ''),
        'password' => trim($_POST['password'] ?? ''),
    ]);
    if ($data === null) {
        $error = 'Layanan tidak dapat dihubungi. Coba lagi.';
    } elseif (!empty($data['success'])) {
        $_SESSION['user'] = $data['user'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = $data['message'] ?? 'Login gagal.';
    }
}

render_head('Masuk', '', false);
?>
<div class="login-wrap">
  <section class="login-card">
    <h1>Masuk ke SkyPort</h1>
    <p class="muted">Sistem operasional internal bandara. Masuk dengan akun staf Anda.</p>
    <?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
    <form method="post">
      <label>Nama Pengguna
        <input name="username" placeholder="mis. admin" required autofocus>
      </label>
      <label>Kata Sandi
        <input name="password" type="password" placeholder="kata sandi" required>
      </label>
      <button type="submit">Masuk</button>
    </form>
    <div class="sample">
      <strong>Kredensial latihan</strong><br>
      admin / admin123<br>
      staff1 / staff1<br>
      staff2 / staff2
    </div>
  </section>
  <aside class="login-note">
    <h2>Anda seorang auditor</h2>
    <p>Setelah masuk, telusuri setiap halaman SkyPort dan nilai keamanannya menggunakan kerangka NIST CSF. Buka tombol <b>❓ Panduan</b> di pojok kanan bawah untuk daftar hal yang perlu diperiksa.</p>
    <p class="muted">Seluruh data pada sistem ini fiktif dan hanya untuk latihan.</p>
  </aside>
</div>
<?php render_foot(); ?>
