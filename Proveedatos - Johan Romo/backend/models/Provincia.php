<?php
class Provincia {
    public $conn;  
    private $table_name = "Provincia";

    public $id;
    public $nombre_provincia;
    public $capital_provincia;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT id, nombre_provincia, capital_provincia 
                  FROM " . $this->table_name . " 
                  ORDER BY nombre_provincia ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>