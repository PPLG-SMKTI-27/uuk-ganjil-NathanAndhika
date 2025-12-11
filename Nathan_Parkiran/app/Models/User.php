<?php

require_once __DIR__ . '/../Core/Database.php';

class User
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function login($username, $password)
  {
    $username = $this->db->escape($username);
    $password = $this->db->escape($password);

    $sql = "SELECT * FROM users 
                WHERE username='$username' AND password='$password' LIMIT 1";
    return $this->db->query($sql)->fetch_assoc();
  }
}
