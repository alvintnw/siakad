<?php
if (isset($_SESSION['user'])) redirect('beranda');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM users WHERE username = ?', [post('username')])->fetch();
    if ($u && password_verify(post('password'), $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$u['id'], 'username'=>$u['username'], 'role'=>$u['role']];
        redirect('beranda');
    }
    sleep(1);
    redirect('login', 'Username atau password salah.', 'danger');
}
?>
<div class="card mx-auto" style="max-width:380px"><div class="card-body">
<h1 class="h4 mb-3">Masuk</h1>
<form method="post"><?= csrf() ?>
  <label class="form-label">Username / NIM / NIDN</label><input name="username" class="form-control mb-3" required>
  <label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" required>
  <button class="btn btn-primary w-100">Masuk</button>
</form></div></div>
