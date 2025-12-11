<?php

$page   = $_GET['page']   ?? 'parkir';
$action = $_GET['action'] ?? 'index';

require_once "app/Core/Controller.php";

switch ($page) {
  case 'parkir':
    require_once "app/Controllers/ParkirController.php";
    $controller = new ParkirController();
    break;

  case 'user':
    require_once "app/Controllers/UserController.php";
    $controller = new UserController();
    break;

  default:
    die("Halaman tidak ditemukan");
}

if (method_exists($controller, $action)) {
  $controller->$action();
} else {
  die("Aksi tidak ditemukan");
}
