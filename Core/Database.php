<?php
class Database
{
  public $pdo;
  public $conn; // Untuk kompatibilitas

  public function __construct()
  {
    $host = "localhost";
    $db   = "parkiran";
    $user = "root";
    $pass = "";

    try {
      $this->pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
      );
      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      // Untuk kompatibilitas dengan kode lama
      $this->conn = $this->pdo;
    } catch (PDOException $e) {
      die("Koneksi gagal: " . $e->getMessage());
    }
  }
}
