<?php
// test_login.php
session_start();
require_once "Core/Database.php";

echo "<h2>Test Database dan Login</h2>";

try {
  $db = new Database();
  echo "✓ Koneksi database berhasil<br>";

  // Test query users
  $stmt = $db->pdo->query("SELECT * FROM users");
  $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo "✓ Jumlah user ditemukan: " . count($users) . "<br><br>";

  if (count($users) > 0) {
    echo "<h3>Data User di Database:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password Hash</th><th>Role</th><th>Test Login</th></tr>";

    foreach ($users as $user) {
      $test_password = "12345678"; // Password default
      $password_match = password_verify($test_password, $user['password']) ? '✓' : '✗';

      echo "<tr>";
      echo "<td>{$user['id_user']}</td>";
      echo "<td>{$user['username']}</td>";
      echo "<td style='font-size:10px'>{$user['password']}</td>";
      echo "<td>{$user['role']}</td>";
      echo "<td>{$password_match}</td>";
      echo "</tr>";
    }
    echo "</table>";

    echo "<br><h3>Cara Login:</h3>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>12345678</strong><br>";
  } else {
    echo "✗ Tidak ada user di database!<br>";
    echo "<a href='setup_database.php'>Setup Database</a>";
  }
} catch (PDOException $e) {
  echo "✗ Error: " . $e->getMessage() . "<br>";
}
