<?php

require_once __DIR__ . '/../Core/Database.php';

class JenisKendaraan
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function all()
  {
    return $this->db->query("SELECT * FROM jenis_kendaraan");
  }
}
