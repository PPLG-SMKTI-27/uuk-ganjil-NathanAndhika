<?php
require_once __DIR__ . '/../../Core/Database.php';

class JenisKendaraan extends Database
{
  public function getAll()
  {
    $stmt = $this->conn->query("SELECT * FROM kendaraan_jenis");
    return $stmt->fetchAll();
  }

  public function getById($id)
  {
    $stmt = $this->conn->prepare("SELECT * FROM kendaraan_jenis WHERE id_jenis = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
}
