<?php
    require_once 'conexion.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $idproducto = $_POST['idproducto'];

        $stmt = $conn->prepare("DELETE FROM articulo WHERE idproducto = ?");

        $stmt->bind_param('i', $idproducto);

        $stmt->execute();

        $stmt->close();
        $conn->close();

        echo json_encode(['res' => true]);
    } else
        echo json_encode(['res' => null]);  