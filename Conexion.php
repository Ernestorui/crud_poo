<?php
class Conexion{
    protected $conn;
    public function __construct() {
        $host = 'localhost';
        $user = 'root';
        $pass = '887866';
        $db = 'inventariodb';

        $this->conn = new mysqli($host, $user, $pass, $db);

        if($this->conn->connect_error)
            die('Conexión fallida: ' . $this->conn->connect_error);
    }
}
?>