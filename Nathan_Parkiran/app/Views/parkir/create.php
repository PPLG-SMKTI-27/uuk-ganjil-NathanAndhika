<?php include __DIR__ . "/../layouts/header.php"; ?>

<h3>Tambah Data Parkir</h3>

<form action="index.php?page=parkir&action=store" method="POST">

  <label>No Plat:</label><br>
  <input type="text" name="no_plat" required><br><br>

  <label>Jenis Kendaraan:</label><br>
  <select name="jenis_id">
    <?php while ($j = $jenis->fetch_assoc()): ?>
      <option value="<?= $j['jenis_id'] ?>">
        <?= $j['nama_jenis'] ?> - Rp <?= $j['tarif'] ?>
      </option>
    <?php endwhile; ?>
  </select><br><br>

  <button type="submit">Simpan</button>
</form>

<?php include __DIR__ . "/../layouts/footer.php"; ?>