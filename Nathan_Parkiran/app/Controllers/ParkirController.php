<?php

require_once __DIR__ . "/../Models/Parkir.php";
require_once __DIR__ . "/../Models/JenisKendaraan.php";

class ParkirController extends Controller
{

  private $parkir;
  private $jenis;

  public function __construct()
  {
    $this->parkir = new Parkir();
    $this->jenis  = new JenisKendaraan();
  }

  public function index()
  {
    $data = $this->parkir->all();
    $this->view("parkir/index", compact("data"));
  }

  public function create()
  {
    $jenis = $this->jenis->all();
    $this->view("parkir/create", compact("jenis"));
  }

  public function store()
  {
    $this->parkir->create($_POST['no_plat'], $_POST['jenis_id'], 1);
    header("Location: index.php?page=parkir");
  }

  public function keluar()
  {
    $this->parkir->updateKeluar($_GET['id']);
    header("Location: index.php?page=parkir");
  }

  public function destroy()
  {
    $this->parkir->delete($_GET['id']);
    header("Location: index.php?page=parkir");
  }
}
