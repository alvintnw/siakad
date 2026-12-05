<?php
$u = wajib_role('dosen');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = post('nilai');
    if (!isset(BOBOT[$nilai])) redirect('nilai', 'Pilih nilai yang valid.', 'danger');
    // Dosen hanya bisa menilai mata kuliah yang diampunya
    $milik = q('SELECT k.id FROM krs k JOIN mata_kuliah m ON m.id=k.mata_kuliah_id JOIN dosen d ON d.id=m.dosen_id
        WHERE k.id=? AND d.user_id=?', [(int)post('krs_id'), $u['id']])->fetchColumn();
    if (!$milik) redirect('nilai', 'Anda tidak berhak menilai data ini.', 'danger');
    q('UPDATE krs SET nilai=? WHERE id=?', [$nilai, $milik]);
    redirect('nilai', 'Nilai disimpan.');
}
$rows = q('SELECT k.id, k.periode, k.nilai, m.kode, m.nama AS mk, s.nim, s.nama FROM krs k
    JOIN mata_kuliah m ON m.id=k.mata_kuliah_id JOIN dosen d ON d.id=m.dosen_id JOIN mahasiswa s ON s.id=k.mahasiswa_id
    WHERE d.user_id=? ORDER BY k.periode DESC, m.kode, s.nim', [$u['id']])->fetchAll();
?>
<h1 class="h4">Input Nilai</h1>
<?php if (!$rows): ?><p class="text-muted">Belum ada mahasiswa yang mengambil mata kuliah Anda.</p><?php endif ?>
<div class="table-responsive"><table class="table table-striped bg-white">
<tr><th>Periode</th><th>Mata Kuliah</th><th>NIM</th><th>Nama</th><th>Nilai</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['periode']) ?></td><td><?= e($r['kode'].' - '.$r['mk']) ?></td><td><?= e($r['nim']) ?></td><td><?= e($r['nama']) ?></td>
<td><form method="post" class="d-flex gap-2"><?= csrf() ?><input type="hidden" name="krs_id" value="<?= (int)$r['id'] ?>">
<select name="nilai" class="form-select form-select-sm" style="width:90px" required><option value="">-</option>
<?php foreach (array_keys(BOBOT) as $n): ?><option <?= $r['nilai'] === $n ? 'selected' : '' ?>><?= $n ?></option><?php endforeach ?></select>
<button class="btn btn-sm btn-primary">Simpan</button></form></td></tr>
<?php endforeach ?></table></div>
