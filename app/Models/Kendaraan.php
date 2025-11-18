<?php
require_once __DIR__ . '/../../Core/Database.php';

class Kendaraan
{
  private $pdo;

  public function __construct()
  {
    $db = new Database();
    $this->pdo = $db->pdo;
  }

  public function getAll()
  {
    try {
      $sql = "SELECT kendaraan.*, kendaraan_jenis.nama_jenis 
              FROM kendaraan 
              JOIN kendaraan_jenis ON kendaraan.id_jenis = kendaraan_jenis.id_jenis
              ORDER BY kendaraan.id_kendaraan DESC";
      $stmt = $this->pdo->prepare($sql);
      $stmt->execute();
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
      error_log("Error in Kendaraan::getAll(): " . $e->getMessage());
      return [];
    }
  }
}
