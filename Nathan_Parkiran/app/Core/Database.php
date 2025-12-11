<?php

class Database
{
  private $host = "localhost";
  private $user = "root";
  private $pass = "";
  private $dbname = "parkir_mall";

  private $conn;

  public function __construct()
  {
    $this->conn = new mysqli(
      $this->host,
      $this->user,
      $this->pass,
      $this->dbname
    );

    if ($this->conn->connect_error) {
      die("Koneksi gagal: " . $this->conn->connect_error);
    }
  }

  public function query($sql)
  {
    return $this->conn->query($sql);
  }

  public function escape($value)
  {
    return $this->conn->real_escape_string($value);
  }

  public function getConnection()
  {
    return $this->conn;
  }
}
