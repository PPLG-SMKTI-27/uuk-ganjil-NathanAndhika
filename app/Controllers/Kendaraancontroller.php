<?php
require_once __DIR__ . "/../Models/Kendaraan.php";

class KendaraanController
{
  private $kendaraanModel;

  public function __construct()
  {
    $this->kendaraanModel = new Kendaraan();
    // HAPUS session_start di sini karena sudah ada di index.php
  }

  public function index()
  {
    // Ambil semua kendaraan
    $data = $this->kendaraanModel->getAll();

    // Kirim ke view
    include __DIR__ . "/../Views/kendaraan/index.php";
  }
}
