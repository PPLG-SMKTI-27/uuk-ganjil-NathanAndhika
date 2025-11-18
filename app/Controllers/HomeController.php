<?php
class HomeController
{
  public function __construct()
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }

    // Cek apakah user sudah login
    if (!isset($_SESSION['user'])) {
      header("Location: index.php?c=auth&m=login");
      exit;
    }
  }

  public function index()
  {
    // Tampilkan dashboard/home
    echo "<h1>Selamat Datang di Sistem Parkir</h1>";
    echo "<p>Halo, " . $_SESSION['user']['nama'] . "!</p>";
    echo "<p>Role: " . $_SESSION['user']['role'] . "</p>";

    echo "<nav>";
    echo "<ul>";
    echo "<li><a href='index.php?c=parkir&m=masuk'>Kendaraan Masuk</a></li>";
    echo "<li><a href='index.php?c=parkir&m=keluar'>Kendaraan Keluar</a></li>";
    echo "<li><a href='index.php?c=kendaraan&m=index'>Data Kendaraan</a></li>";
    echo "<li><a href='index.php?c=auth&m=logout'>Logout</a></li>";
    echo "</ul>";
    echo "</nav>";
  }
}
