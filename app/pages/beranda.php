<?php $u = wajib_role('admin','dosen','mahasiswa'); ?>
<h1 class="h3">Selamat datang, <?= e($u['username']) ?></h1>
<p class="text-muted">Peran: <?= e($u['role']) ?> &middot; Periode <?= e(periode()) ?></p>
<?php if ($u['role'] === 'admin'): ?>
<div class="row g-3">
<?php foreach (['mahasiswa'=>'Mahasiswa','dosen'=>'Dosen','mata_kuliah'=>'Mata Kuliah'] as $t => $label): ?>
  <div class="col-md-4"><div class="card"><div class="card-body">
    <div class="text-muted"><?= $label ?></div><div class="display-6"><?= (int)q("SELECT COUNT(*) FROM $t")->fetchColumn() ?></div>
  </div></div></div>
<?php endforeach ?>
</div>
<?php endif ?>
