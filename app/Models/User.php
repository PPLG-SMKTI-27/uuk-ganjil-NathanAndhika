<?php
require_once __DIR__ . '/../../Core/Database.php';

class User
{
  private $pdo;

  public function __construct()
  {
    $db = new Database();
    $this->pdo = $db->pdo;
  }

  public function findByUsername($username)
  {
    try {
      $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";
      $stmt = $this->pdo->prepare($sql);
      $stmt->execute([$username]);

      return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
      // Log error untuk debugging
      error_log("Error in User::findByUsername(): " . $e->getMessage());
      return false;
    }
  }

  public function checkLogin($username, $password)
  {
    // Cari user berdasarkan username
    $user = $this->findByUsername($username);

    // Jika user tidak ditemukan
    if (!$user) {
      return false;
    }

    // Verifikasi password hash dengan password_verify
    if (password_verify($password, $user['password'])) {
      return $user;  // login berhasil
    }

    return false; // jika password salah
  }

  // Method lainnya...

  public function getAll()
  {
    $stmt = $this->pdo->query("SELECT * FROM users");
    return $stmt->fetchAll();
  }

  public function getById($id)
  {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
}
