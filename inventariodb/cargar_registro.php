<?php

    require_once 'conexion.php';

    $stmt = $conn->prepare('SELECT * FROM articulo');

    $stmt->execute();
    $results = $stmt->get_result();

    $articulo = [];
    foreach($results as $row)
        $articulo[] = $row;
    echo json_encode($articulo);