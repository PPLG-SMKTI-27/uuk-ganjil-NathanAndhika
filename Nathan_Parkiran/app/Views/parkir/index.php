<?php include __DIR__ . "/../layouts/header.php"; ?>

<a href="index.php?page=parkir&action=create">Tambah Data Parkir</a><br><br>

<table border="1" cellpadding="6">
  <tr>
    <th>No</th>
    <th>No Plat</th>
    <th>Jenis</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Total Bayar</th>
    <th>Aksi</th>
  </tr>

  <?php $no = 1; ?>
  <?php while ($row = $data->fetch_assoc()): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['no_plat'] ?></td>
      <td><?= $row['nama_jenis'] ?></td>
      <td><?= $row['waktu_masuk'] ?></td>
      <td><?= $row['waktu_keluar'] ?? '-' ?></td>
      <td><?= $row['total_bayar'] ?? '-' ?></td>
      <td>
        <?php if (!$row['waktu_keluar']): ?>
          <a href="index.php?page=parkir&action=keluar&id=<?= $row['parkir_id'] ?>">Keluar</a>
        <?php endif; ?>

        <a href="index.php?page=parkir&action=destroy&id=<?= $row['parkir_id'] ?>"
          onclick="return confirm('Yakin hapus?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>

</table>

<?php include __DIR__ . "/../layouts/footer.php"; ?>