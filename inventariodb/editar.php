<?php
    require_once 'conexion.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $idproducto = $_POST['id'];

        $stmt = $conn->prepare('SELECT * FROM articulo WHERE idproducto = ?');

        $stmt->bind_param('i', $nie);

        $stmt->execute();

        $result = $stmt->get_result();
        $estudiante = $result->fetch_assoc();

        $stmt->close();
        $conn->close();

        echo json_encode($articulo);

    } else 
        echo json_encode(['res' => null]); 