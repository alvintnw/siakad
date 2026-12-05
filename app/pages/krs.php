<?php
$u = wajib_role('mahasiswa');
$mhs = q('SELECT id FROM mahasiswa WHERE user_id = ?', [$u['id']])->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mk = (int)post('mk');
    if (post('aksi') === 'batal') {
        $s = q('DELETE FROM krs WHERE mahasiswa_id=? AND mata_kuliah_id=? AND periode=? AND nilai IS NULL', [$mhs, $mk, periode()]);
        redirect('krs', $s->rowCount() ? 'Mata kuliah dibatalkan.' : 'Tidak bisa dibatalkan (sudah dinilai).', $s->rowCount() ? 'success' : 'danger');
    }
    db()->beginTransaction();
    // Kunci baris mahasiswa agar dua permintaan bersamaan tidak melewati batas SKS
    q('SELECT id FROM mahasiswa WHERE id = ? FOR UPDATE', [$mhs]);
    $sks = q('SELECT sks FROM mata_kuliah WHERE id = ?', [$mk])->fetchColumn();
    // FOR UPDATE: baca data terbaru, bukan snapshot transaksi
    $total = (int)q('SELECT COALESCE(SUM(m.sks),0) FROM krs k JOIN mata_kuliah m ON m.id=k.mata_kuliah_id WHERE k.mahasiswa_id=? AND k.periode=? FOR UPDATE', [$mhs, periode()])->fetchColumn();
    $ada = q('SELECT id FROM krs WHERE mahasiswa_id=? AND mata_kuliah_id=? AND periode=? FOR UPDATE', [$mhs, $mk, periode()])->fetch();
    $galat = match (true) {
        $sks === false => 'Mata kuliah tidak ditemukan.',
        (bool)$ada => 'Mata kuliah sudah diambil.',
        $total + $sks > MAKS_SKS => 'Melebihi batas ' . MAKS_SKS . ' SKS.',
        default => '',
    };
    if ($galat !== '') { db()->rollBack(); redirect('krs', $galat, 'danger'); }
    q('INSERT INTO krs (mahasiswa_id, mata_kuliah_id, periode) VALUES (?,?,?)', [$mhs, $mk, periode()]);
    db()->commit();
    redirect('krs', 'Mata kuliah ditambahkan.');
}

$rows = q('SELECT m.id, m.kode, m.nama, m.sks, d.nama AS dosen, k.id AS krs_id, k.nilai
    FROM mata_kuliah m JOIN dosen d ON d.id=m.dosen_id
    LEFT JOIN krs k ON k.mata_kuliah_id=m.id AND k.mahasiswa_id=? AND k.periode=? ORDER BY m.kode', [$mhs, periode()])->fetchAll();
$total = array_sum(array_map(fn($r) => $r['krs_id'] ? (int)$r['sks'] : 0, $rows));
?>
<h1 class="h4">Kartu Rencana Studi &mdash; <?= e(periode()) ?></h1>
<p>Total diambil: <strong><?= $total ?></strong> / <?= MAKS_SKS ?> SKS</p>
<div class="table-responsive"><table class="table table-striped bg-white">
<tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['kode']) ?></td><td><?= e($r['nama']) ?></td><td><?= (int)$r['sks'] ?></td><td><?= e($r['dosen']) ?></td><td>
<?php if ($r['nilai'] !== null): ?><span class="badge bg-secondary">Sudah dinilai</span>
<?php else: ?><form method="post"><?= csrf() ?><input type="hidden" name="mk" value="<?= (int)$r['id'] ?>">
<input type="hidden" name="aksi" value="<?= $r['krs_id'] ? 'batal' : 'ambil' ?>">
<button class="btn btn-sm btn-<?= $r['krs_id'] ? 'danger' : 'success' ?>"><?= $r['krs_id'] ? 'Batalkan' : 'Ambil' ?></button></form><?php endif ?>
</td></tr><?php endforeach ?></table></div>
