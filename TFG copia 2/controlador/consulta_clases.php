<?php

    require_once "../modelo/conexionPDO.php";
    require_once "../modelo/clases.php";


    try {
        //Crear conexión y objeto clase
        $baseDatos = new BaseDatos();
        $conexion = $baseDatos->CrearConexion();
        $claseObj = new Clase($conexion);

        //Variable que recoge el num registros que queremos que se muestren
        $num_registros = 7;
        //Variable que inidica en que página de nuestra paginación nos encontramos
        $pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
        //Variable que indica desde qué registro queremos que se muestren los resultados
        $empezar_desde = ($pagina - 1) * $num_registros;

        // Obtener los datos seleccionados en los filtros de búsqueda
        $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
        $profesor = isset($_GET['profesor']) ? $_GET['profesor'] : '';

        //Realizar la consulta a través del objeto Clase
        $registros = $claseObj->consultarClases($fecha, $profesor, $empezar_desde, $num_registros);

        // Obtener lista de profesores para el filtro
        $consultaProfesores = $conexion->prepare("SELECT nombre, email FROM profesores");
        $consultaProfesores->execute();
        $profesores = $consultaProfesores->fetchAll(PDO::FETCH_ASSOC);

        // Construir la parte de la consulta SQL para los filtros
        $where = "WHERE 1=1";
            if (!empty($fecha)) {
                $where .= " AND clases.dia_hora BETWEEN :fecha_inicio AND :fecha_fin";
                }
                if (!empty($profesor)) {
                    $where .= " AND clases.profesor = :profesor";
                }
        // Contar el número total de filas para la paginación
        $consulta_count = $conexion->prepare("SELECT COUNT(*) FROM clases $where AND clases.dia_hora >= CURRENT_TIMESTAMP");

            if (!empty($fecha)) {
                $fecha_inicio = $fecha . " 00:00:00";
                $fecha_fin = $fecha . " 23:59:59";
                $consulta_count->bindParam(":fecha_inicio", $fecha_inicio);
                $consulta_count->bindParam(":fecha_fin", $fecha_fin);
            }
            if (!empty($profesor)) {
                $consulta_count->bindParam(":profesor", $profesor);
            }

        $consulta_count->execute();
        $num_filas = $consulta_count->fetchColumn();

        // Calcular el número total de páginas
        $num_paginas = ceil($num_filas/$num_registros);

    } catch (Exception $e){

        die("Error al consultar las clases: " . $e->getMessage());
    }


?>