<?php
// Pastikan session_start() di paling atas
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$controller = $_GET['c'] ?? 'auth';
$method = $_GET['m'] ?? 'index';

// Controller yang tidak perlu login
$publicControllers = ['auth'];

// Redirect ke login jika belum login dan mengakses controller protected
if (!in_array($controller, $publicControllers) && !isset($_SESSION['user'])) {
  header("Location: index.php?c=auth&m=login");
  exit;
}

$controllerClass = ucfirst($controller) . 'Controller';
$controllerFile = "../app/Controllers/{$controllerClass}.php";

if (file_exists($controllerFile)) {
  require_once $controllerFile;

  if (class_exists($controllerClass)) {
    $ctrl = new $controllerClass();

    if (method_exists($ctrl, $method)) {
      $ctrl->$method();
    } else {
      echo "404 Not Found: Method $method tidak ada di $controllerClass";
    }
  } else {
    echo "404 Not Found: Class $controllerClass tidak ditemukan";
  }
} else {
  echo "404 Not Found: Controller file $controllerFile tidak ditemukan";
}
