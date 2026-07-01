<?php
   
    require_once 'conexion.php';

   if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $idproducto = $_POST['idproducto'];
    $descripcion = $_POST['descricion'];
    $fecha_adquisicion = $_POST['fecha_adquisicion'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $total = $_POST['total'];

   

   if($process == 'new') {
        $stmt = $conn->prepare("INSERT INTO articulo(idproducto, descripcion, fecha_adquisicion, cantidad, precio, total) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('issiii', $idproducto, $descripcion, $fecha_adquisicion, $cantidad, $precio, $total );
   } else {
        $stmt = $conn->prepare("UPDATE articulo SET idproducto = ?, descripcion = ?, fecha_adquisicion = ?, cantidad = ?, precio = ?, total = ? WHERE idproducto = ?");
        $stmt->bind_param('ssiiii', $descripcion, $fecha_adquisicion, $cantidad, $precio, $total, $id);
   }
   }
  
   if($stmt->execute()) {
       $stmt->close();
       $conn->close();
   
       echo json_encode(['res' => true]);
   } else
        echo json_encode(['res' => false]);