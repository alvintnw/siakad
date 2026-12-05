<?php
$u = wajib_role('admin','dosen','mahasiswa');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hash = q('SELECT password FROM users WHERE id = ?', [$u['id']])->fetchColumn();
    if (!password_verify(post('lama'), $hash)) redirect('password', 'Password lama salah.', 'danger');
    if (strlen(post('baru')) < 8) redirect('password', 'Password baru minimal 8 karakter.', 'danger');
    q('UPDATE users SET password = ? WHERE id = ?', [password_hash(post('baru'), PASSWORD_DEFAULT), $u['id']]);
    redirect('beranda', 'Password diganti.');
}
?>
<h1 class="h4">Ganti Password</h1>
<form method="post" style="max-width:380px"><?= csrf() ?>
  <label class="form-label">Password lama</label><input type="password" name="lama" class="form-control mb-3" required>
  <label class="form-label">Password baru</label><input type="password" name="baru" minlength="8" class="form-control mb-3" required>
  <button class="btn btn-primary">Simpan</button>
</form>
