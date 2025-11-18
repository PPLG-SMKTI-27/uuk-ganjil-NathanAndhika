<?php
require_once "../app/Models/User.php";

class AuthController
{
  private $userModel;

  public function __construct()
  {
    $this->userModel = new User();
  }

  public function login()
  {
    include __DIR__ . "/../Views/Auth/login.php";
  }

  public function loginProcess()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $username = trim($_POST['username']);
      $password = trim($_POST['password']);

      echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px;'>";
      echo "<strong>Debug Info:</strong><br>";
      echo "Username: " . htmlspecialchars($username) . "<br>";
      echo "Password length: " . strlen($password) . "<br>";

      // Ambil user dari model
      $user = $this->userModel->findByUsername($username);

      if ($user) {
        echo "User ditemukan: " . $user['nama'] . "<br>";
        echo "Password hash: " . $user['password'] . "<br>";
        echo "Hash length: " . strlen($user['password']) . "<br>";

        $passwordValid = password_verify($password, $user['password']);
        echo "Password verify: " . ($passwordValid ? 'TRUE' : 'FALSE') . "<br>";

        if ($passwordValid) {
          echo "<strong style='color: green;'>LOGIN BERHASIL!</strong><br>";

          // Login sukses
          $_SESSION['user'] = [
            'id_user' => $user['id_user'],
            'nama'    => $user['nama'],
            'role'    => $user['role']
          ];

          echo "</div>";
          header("Location: index.php?c=parkir&m=masuk");
          exit;
        } else {
          $error = "Password salah!";
          echo "<strong style='color: red;'>PASSWORD SALAH!</strong><br>";
        }
      } else {
        $error = "Username tidak ditemukan!";
        echo "<strong style='color: red;'>USERNAME TIDAK DITEMUKAN!</strong><br>";
      }

      echo "</div>";

      include __DIR__ . "/../Views/Auth/login.php";
      return;
    }

    header("Location: index.php?c=auth&m=login");
    exit;
  }

  public function logout()
  {
    session_destroy();
    header("Location: index.php?c=auth&m=login");
    exit;
  }
}
