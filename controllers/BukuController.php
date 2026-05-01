<?php

require_once dirname (__DIR__). "/config/Database.php";
require_once dirname (__DIR__) . "/models/Buku.php";

class BukuController {
    public $model;
    
    public function __construct() {

        $database = new Database();
        $db = $database->connect();
        
        $this->model = new Daftar_Buku($db);
    }
}

?>