<?php
require_once 'Crud.php';
$articulo = new Crud();
$articulo->descripcion = 'Laptop Dell';
$articulo->fecha_adquisicion = '2024-01-15';
$articulo->cantidad = 5;
$articulo->precio = 800.00;
$articulo->total = 4000;
$articulo->guardar();
?>