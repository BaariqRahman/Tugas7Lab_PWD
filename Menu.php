<?php 
require_once "Database.php";

class Menu{
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function tampilMenu(){
        $query = "SELECT * FROM menu";
        return $this->db->conn->query($query);
    }
}
