<?php
require_once 'Conexion.php';
require_once 'Articulo.php';
class Crud extends Conexion{

    public function mostrar() {
        $stmt = $this->conn->prepare("SELECT * FROM articulo");
        $stmt->execute();
        $result = $stmt->get_result();
        $articulos = [];
        foreach($result as $row)
            $articulos[] = $row;
        return $articulos;
    }
    public function mostrar_por_id($id) {
        $stmt = $this->conn->prepare("SELECT * FROM articulo WHERE idproducto=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    public function guardar() {
        $stmt = $this->conn->prepare("INSERT INTO articulo(descripcion, fecha_adquisicion, cantidad, precio, total) VALUES(?,?,?,?,?)");
        $stmt->bind_param('ssidi',
         $this->descripcion, 
         $this->fecha_adquisicion,
          $this->cantidad, 
          $this->precio,
           $this->total
           );
        return $stmt->execute();
    }
    public function actualizar($id) {
        $stmt = $this->conn->prepare("UPDATE articulo SET descripcion=?, fecha_adquisicion=?, cantidad=?, precio=?, total=? WHERE idproducto=?");
        $stmt->bind_param('ssidii', $this->descripcion, $this->fecha_adquisicion, $this->cantidad, $this->precio, $this->total, $id);
        return $stmt->execute();
    }
    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM articulo WHERE idproducto=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
?>