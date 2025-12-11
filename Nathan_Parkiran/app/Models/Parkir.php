<?php

require_once __DIR__ . '/../Core/Database.php';

class Parkir
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function create($no_plat, $jenis_id, $user_id)
  {
    $no_plat = $this->db->escape($no_plat);
    $sql = "INSERT INTO parkir (no_plat, jenis_id, waktu_masuk, user_id)
                VALUES ('$no_plat', $jenis_id, NOW(), $user_id)";
    return $this->db->query($sql);
  }

  public function all()
  {
    $sql = "SELECT p.*, j.nama_jenis, j.tarif
                FROM parkir p
                JOIN jenis_kendaraan j ON j.jenis_id = p.jenis_id
                ORDER BY parkir_id DESC";
    return $this->db->query($sql);
  }

  public function find($id)
  {
    $sql = "SELECT * FROM parkir WHERE parkir_id = $id";
    return $this->db->query($sql)->fetch_assoc();
  }

  public function updateKeluar($id)
  {
    $sql = "UPDATE parkir
                SET waktu_keluar = NOW(),
                    total_bayar = (SELECT tarif FROM jenis_kendaraan 
                                   WHERE jenis_id = parkir.jenis_id)
                WHERE parkir_id = $id";
    return $this->db->query($sql);
  }

  public function delete($id)
  {
    $sql = "DELETE FROM parkir WHERE parkir_id = $id";
    return $this->db->query($sql);
  }
}
