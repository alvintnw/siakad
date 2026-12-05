<?php $u = $_SESSION['user'] ?? null; $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$menu = match ($u['role'] ?? '') {
    'admin' => ['mahasiswa'=>'Mahasiswa','dosen'=>'Dosen','matakuliah'=>'Mata Kuliah'],
    'dosen' => ['nilai'=>'Input Nilai'],
    'mahasiswa' => ['krs'=>'KRS','khs'=>'KHS'],
    default => [],
}; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIAKAD</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4"><div class="container justify-content-start gap-3 flex-wrap">
  <a class="navbar-brand" href="?p=beranda">SIAKAD</a>
  <?php foreach ($menu as $k => $label): ?><a class="nav-link text-white" href="?p=<?= $k ?>"><?= $label ?></a><?php endforeach ?>
  <?php if ($u): ?>
    <a class="nav-link text-white ms-auto" href="?p=password">Ganti Password</a>
    <form method="post" action="?p=logout" class="m-0"><?= csrf() ?><button class="btn btn-sm btn-light">Keluar (<?= e($u['username']) ?>)</button></form>
  <?php endif ?>
</div></nav>
<main class="container pb-5">
  <?php if ($flash): ?><div class="alert alert-<?= e($flash[0]) ?>"><?= e($flash[1]) ?></div><?php endif ?>
  <?= $konten ?>
</main>
</body>
</html>
