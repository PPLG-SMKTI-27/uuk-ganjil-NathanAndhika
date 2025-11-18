<?php if (!empty($data)): ?>
  <?php foreach ($data as $parkir): ?>
    <tr>
      <td><?= $parkir['id_parkir'] ?></td>
      <td><?= $parkir['plat_nomor'] ?></td>
      <td><?= $parkir['nama_jenis'] ?></td>
      <td><?= $parkir['waktu_masuk'] ?></td>
      <td>
        <form method="post" action="index.php?c=parkir&m=prosesKeluar">
          <input type="hidden" name="id_parkir" value="<?= $parkir['id_parkir'] ?>">
          <input type="number" name="total_bayar" placeholder="Total Bayar" required>
          <button type="submit">Keluar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
<?php else: ?>
  <tr>
    <td colspan="5">Tidak ada kendaraan aktif.</td>
  </tr>
<?php endif; ?>