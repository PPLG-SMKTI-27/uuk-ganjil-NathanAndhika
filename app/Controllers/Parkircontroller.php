<?php
require_once __DIR__ . "/../Models/Parkir.php";
require_once __DIR__ . "/../Models/Kendaraan.php";

class ParkirController
{
  private $parkirModel;
  private $kendaraanModel;

  public function __construct()
  {
    // Cek session
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }

    // Validasi login
    if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id_user'])) {
      header("Location: index.php?c=auth&m=login");
      exit;
    }

    $this->parkirModel = new Parkir();
    $this->kendaraanModel = new Kendaraan();
  }

  // Halaman input kendaraan masuk
  public function masuk()
  {
    $data = $this->kendaraanModel->getAll();
    include __DIR__ . "/../Views/parkir/masuk.php";
  }

  // Simpan kendaraan masuk
  public function simpanMasuk()
  {
    // Validasi input
    if (!isset($_POST['id_kendaraan'])) {
      $_SESSION['error'] = "Pilih kendaraan terlebih dahulu!";
      header("Location: index.php?c=parkir&m=masuk");
      exit;
    }

    // Pastikan session user ada
    if (!isset($_SESSION['user']['id_user'])) {
      header("Location: index.php?c=auth&m=login");
      exit;
    }

    $id_kendaraan = $_POST['id_kendaraan'];
    $id_petugas = $_SESSION['user']['id_user'];

    // Simpan ke database
    $result = $this->parkirModel->kendaraanMasuk($id_kendaraan, $id_petugas);

    if ($result) {
      $_SESSION['success'] = "Kendaraan berhasil dicatat masuk!";
    } else {
      $_SESSION['error'] = "Gagal mencatat kendaraan masuk!";
    }

    header("Location: index.php?c=parkir&m=masuk");
    exit;
  }

  // Halaman kendaraan keluar
  public function keluar()
  {
    $data = $this->parkirModel->getActive();
    include __DIR__ . "/../Views/parkir/keluar.php";
  }

  // Proses kendaraan keluar
  public function prosesKeluar()
  {
    if (isset($_POST['id_parkir']) && isset($_POST['total_bayar'])) {
      $this->parkirModel->kendaraanKeluar($_POST['id_parkir'], $_POST['total_bayar']);
      $_SESSION['success'] = "Kendaraan berhasil dicatat keluar!";
    }

    header("Location: index.php?c=parkir&m=keluar");
    exit;
  }
}
