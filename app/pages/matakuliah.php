<?php
wajib_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)post('id');
        if (post('aksi') === 'hapus') {
            q('DELETE FROM mata_kuliah WHERE id = ?', [$id]);
            redirect('matakuliah', 'Mata kuliah dihapus.');
        }
        $data = [post('kode'), post('nama'), (int)post('sks'), (int)post('dosen_id')];
        if ($data[0] === '' || $data[1] === '' || $data[2] < 1 || $data[2] > 6) redirect('matakuliah', 'Isian tidak valid (SKS 1-6).', 'danger');
        if ($id) q('UPDATE mata_kuliah SET kode=?, nama=?, sks=?, dosen_id=? WHERE id=?', [...$data, $id]);
        else q('INSERT INTO mata_kuliah (kode,nama,sks,dosen_id) VALUES (?,?,?,?)', $data);
        redirect('matakuliah', 'Mata kuliah disimpan.');
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        redirect('matakuliah', 'Gagal: kode duplikat atau mata kuliah sudah diambil mahasiswa.', 'danger');
    }
}
$edit = isset($_GET['edit']) ? q('SELECT * FROM mata_kuliah WHERE id = ?', [(int)$_GET['edit']])->fetch() : false;
$dosen = q('SELECT id, nama FROM dosen ORDER BY nama')->fetchAll();
$rows = q('SELECT m.*, d.nama AS dosen FROM mata_kuliah m JOIN dosen d ON d.id = m.dosen_id ORDER BY m.kode')->fetchAll();
?>
<h1 class="h4">Data Mata Kuliah</h1>
<form method="post" class="row g-2 mb-4"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="col-md-2"><input name="kode" class="form-control" placeholder="Kode" value="<?= e($edit['kode'] ?? '') ?>" required></div>
  <div class="col-md"><input name="nama" class="form-control" placeholder="Nama mata kuliah" value="<?= e($edit['nama'] ?? '') ?>" required></div>
  <div class="col-md-1"><input name="sks" type="number" min="1" max="6" class="form-control" placeholder="SKS" value="<?= e($edit['sks'] ?? '') ?>" required></div>
  <div class="col-md-3"><select name="dosen_id" class="form-select" required><option value="">Pilih dosen</option>
    <?php foreach ($dosen as $d): ?><option value="<?= (int)$d['id'] ?>" <?= ($edit['dosen_id'] ?? 0) == $d['id'] ? 'selected' : '' ?>><?= e($d['nama']) ?></option><?php endforeach ?></select></div>
  <div class="col-md-auto"><button class="btn btn-primary"><?= $edit ? 'Perbarui' : 'Tambah' ?></button></div>
</form>
<div class="table-responsive"><table class="table table-striped bg-white">
<tr><th>Kode</th><th>Nama</th><th>SKS</th><th>Dosen</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['kode']) ?></td><td><?= e($r['nama']) ?></td><td><?= (int)$r['sks'] ?></td><td><?= e($r['dosen']) ?></td>
<td class="d-flex gap-2"><a class="btn btn-sm btn-warning" href="?p=matakuliah&edit=<?= (int)$r['id'] ?>">Ubah</a>
<form method="post" onsubmit="return confirm('Hapus data ini?')"><?= csrf() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
<?php endforeach ?></table></div>
