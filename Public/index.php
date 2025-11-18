<?php
session_start();

$controller = $_GET['c'] ?? 'home';
$method = $_GET['m'] ?? 'index';

$controllerClass = ucfirst($controller) . 'Controller';
require_once "../app/Controllers/{$controllerClass}.php";

$ctrl = new $controllerClass();

if (method_exists($ctrl, $method)) {
  $ctrl->$method();
} else {
  echo "404 Not Found: Method $method tidak ada di $controllerClass";
}
