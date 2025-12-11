<?php

require_once __DIR__ . "/../Models/User.php";

class UserController extends Controller
{
  private $user;

  public function __construct()
  {
    $this->user = new User();
  }

  public function loginForm()
  {
    $this->view("user/login");
  }

  public function login()
  {
    $data = $this->user->login($_POST['username'], $_POST['password']);
    if ($data) {
      echo "Login berhasil";
    } else {
      echo "Login gagal";
    }
  }
}
