<h2>Kendaraan Masuk</h2>

<form action="index.php?c=parkir&m=simpanMasuk" method="POST">
  <select name="id_kendaraan">
    <?php foreach ($data as $k): ?>
      <option value="<?= $k['id_kendaraan'] ?>">
        <?= $k['plat_nomor'] ?> - <?= $k['nama_jenis'] ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Masuk</button>
</form>