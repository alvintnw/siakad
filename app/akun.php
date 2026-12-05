<?php
/** CRUD untuk data yang punya akun login. $kolom: nama_kolom => [label, tipe] */
function halaman_akun(string $tabel, string $kunci, string $judul, array $kolom): void {
    wajib_role('admin');
    $id = (int)($_GET['edit'] ?? 0);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if (post('aksi') === 'hapus') {
                q("DELETE u FROM users u JOIN $tabel t ON t.user_id = u.id WHERE t.id = ?", [(int)post('id')]);
                redirect($tabel, "$judul dihapus.");
            }
            $data = [];
            foreach ($kolom as $k => $_) {
                $data[$k] = post($k);
                if ($data[$k] === '') redirect($tabel, 'Semua isian wajib diisi.', 'danger');
            }
            $id = (int)post('id');
            $pw = post('password');
            if (($id === 0 || $pw !== '') && strlen($pw) < 8) redirect($tabel, 'Password minimal 8 karakter.', 'danger');

            db()->beginTransaction();
            if ($id === 0) {
                q('INSERT INTO users (username, password, role) VALUES (?,?,?)',
                    [$data[$kunci], password_hash($pw, PASSWORD_DEFAULT), $tabel]);
                $cols = implode(',', array_keys($data));
                $tanya = implode(',', array_fill(0, count($data), '?'));
                q("INSERT INTO $tabel (user_id,$cols) VALUES (?,$tanya)",
                    [db()->lastInsertId(), ...array_values($data)]);
            } else {
                $set = implode(',', array_map(fn($k) => "$k = ?", array_keys($data)));
                q("UPDATE $tabel SET $set WHERE id = ?", [...array_values($data), $id]);
                q("UPDATE users u JOIN $tabel t ON t.user_id = u.id SET u.username = ? WHERE t.id = ?", [$data[$kunci], $id]);
                if ($pw !== '') {
                    q("UPDATE users u JOIN $tabel t ON t.user_id = u.id SET u.password = ? WHERE t.id = ?",
                        [password_hash($pw, PASSWORD_DEFAULT), $id]);
                }
            }
            db()->commit();
            redirect($tabel, "$judul disimpan.");
        } catch (PDOException $ex) {
            if (db()->inTransaction()) db()->rollBack();
            error_log($ex->getMessage());
            redirect($tabel, 'Gagal: data duplikat, tidak valid, atau masih dipakai data lain.', 'danger');
        }
    }

    $edit = $id ? q("SELECT * FROM $tabel WHERE id = ?", [$id])->fetch() : false;
    $rows = q("SELECT * FROM $tabel ORDER BY $kunci")->fetchAll();
    ?>
    <h1 class="h4">Data <?= e($judul) ?></h1>
    <form method="post" class="row g-2 mb-4"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <?php foreach ($kolom as $k => [$label, $tipe]): ?>
        <div class="col-md"><input name="<?= $k ?>" type="<?= $tipe ?>" class="form-control" placeholder="<?= e($label) ?>" value="<?= e($edit[$k] ?? '') ?>" required></div>
      <?php endforeach ?>
      <div class="col-md"><input name="password" type="password" minlength="8" class="form-control" placeholder="<?= $edit ? 'Password baru (opsional)' : 'Password awal' ?>" <?= $edit ? '' : 'required' ?>></div>
      <div class="col-md-auto"><button class="btn btn-primary"><?= $edit ? 'Perbarui' : 'Tambah' ?></button></div>
    </form>
    <div class="table-responsive"><table class="table table-striped bg-white">
      <tr><?php foreach ($kolom as [$label]): ?><th><?= e($label) ?></th><?php endforeach ?><th>Aksi</th></tr>
      <?php foreach ($rows as $r): ?><tr>
        <?php foreach ($kolom as $k => $_): ?><td><?= e($r[$k]) ?></td><?php endforeach ?>
        <td class="d-flex gap-2"><a class="btn btn-sm btn-warning" href="?p=<?= $tabel ?>&edit=<?= (int)$r['id'] ?>">Ubah</a>
          <form method="post" onsubmit="return confirm('Hapus data ini?')"><?= csrf() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td>
      </tr><?php endforeach ?>
    </table></div>
    <?php
}
