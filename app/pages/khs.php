<?php
$u = wajib_role('mahasiswa');
$rows = q('SELECT k.periode, k.nilai, m.kode, m.nama, m.sks FROM krs k
    JOIN mata_kuliah m ON m.id=k.mata_kuliah_id JOIN mahasiswa s ON s.id=k.mahasiswa_id
    WHERE s.user_id=? ORDER BY k.periode, m.kode', [$u['id']])->fetchAll();
$per = [];
foreach ($rows as $r) $per[$r['periode']][] = $r;
?>
<h1 class="h4">Kartu Hasil Studi</h1>
<p>IPK: <strong><?= ipk($rows) ?></strong></p>
<?php if (!$rows): ?><p class="text-muted">Belum ada mata kuliah diambil.</p><?php endif ?>
<?php foreach ($per as $nama => $isi): ?>
<h2 class="h6 mt-4"><?= e($nama) ?> &middot; IPS <?= ipk($isi) ?></h2>
<div class="table-responsive"><table class="table table-striped bg-white">
<tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th></tr>
<?php foreach ($isi as $r): ?><tr><td><?= e($r['kode']) ?></td><td><?= e($r['nama']) ?></td><td><?= (int)$r['sks'] ?></td><td><?= e($r['nilai'] ?? 'Belum ada') ?></td></tr><?php endforeach ?>
</table></div>
<?php endforeach ?>
<button class="btn btn-outline-primary d-print-none" onclick="window.print()">Cetak</button>
