<?php
// KONFIGURASI DATABASE
$host = "localhost";
$dbname = "parkiran";
$user = "root";
$pass = "";

try {
  // KONEKSI PDO
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  echo "Koneksi berhasil!<br>";
} catch (PDOException $e) {
  die("Koneksi gagal: " . $e->getMessage());
}

// DATA ADMIN YANG AKAN DIMASUKKAN
$nama = "Admin Utama";
$username = "admin";
$password = password_hash("12345678", PASSWORD_DEFAULT); // Password di-hash
$role = "admin";

// QUERY INSERT
$sql = "INSERT INTO users (nama, username, password, role)
        VALUES (:nama, :username, :password, :role)";

$stmt = $pdo->prepare($sql);

$insert = $stmt->execute([
  ':nama' => $nama,
  ':username' => $username,
  ':password' => $password,
  ':role' => $role
]);

if ($insert) {
  echo "Admin berhasil ditambahkan ke database!";
} else {
  echo "Gagal menambahkan admin!";
}
