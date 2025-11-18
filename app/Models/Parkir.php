<?php
require_once __DIR__ . '/../../Core/Database.php';

class Parkir extends Database
{
  public function __construct()
  {
    parent::__construct();
  }

  // Kendaraan masuk parkir
  public function kendaraanMasuk($id_kendaraan, $id_petugas)
  {
    $stmt = $this->conn->prepare("
            INSERT INTO parkir (id_kendaraan, waktu_masuk, id_petugas)
            VALUES (?, NOW(), ?)
        ");
    return $stmt->execute([$id_kendaraan, $id_petugas]);
  }

  // Mendapatkan daftar kendaraan yang belum keluar
  public function getActive()
  {
    $sql = "SELECT parkir.*, kendaraan.plat_nomor, kendaraan_jenis.nama_jenis 
            FROM parkir
            JOIN kendaraan ON parkir.id_kendaraan = kendaraan.id_kendaraan
            JOIN kendaraan_jenis ON kendaraan.id_jenis = kendaraan_jenis.id_jenis
            WHERE parkir.waktu_keluar IS NULL
            ORDER BY parkir.id_parkir DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // Get detail transaksi berdasarkan ID
  public function getById($id)
  {
    $stmt = $this->conn->prepare("SELECT * FROM parkir WHERE id_parkir = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
  }

  // Kendaraan keluar parkir
  public function kendaraanKeluar($id_parkir, $total)
  {
    $stmt = $this->conn->prepare("
            UPDATE parkir
            SET waktu_keluar = NOW(),
            total_bayar = ?
            WHERE id_parkir = ?
        ");
    return $stmt->execute([$total, $id_parkir]);
  }
}
