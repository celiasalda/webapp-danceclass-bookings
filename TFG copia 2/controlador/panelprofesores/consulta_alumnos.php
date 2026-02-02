<?php

    require_once "../../modelo/conexionPDO.php";
    require_once "../../modelo/alumnos.php";


    session_start();

    if(!isset($_SESSION["usuario_profesor"])){

        header ("location:login.php");
    }
    
    try{
        //Crear conexión con la BBDD
        $baseDatos= new BaseDatos();
        $conexion=$baseDatos->CrearConexion();

        //Crear el objeto de la clase Alumno
        $alumnoObj= new Alumno($conexion);


        // Obtener los filtros de búsqueda
        $name = isset($_GET['name']) ? $_GET['name'] : '' ;
        $name = "%" . $name . "%";
        $email = isset($_GET['email']) ? $_GET['email'] : '';
        //Variable que recoge el num registros que queremos que se muestren
        $num_registros = 10;
        //Variable que inidica en que página de nuestra paginación nos encontramos
        $pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
        //Variable que indica desde qué registro queremos que se muestren los resultados
        $empezar_desde = ($pagina - 1) * $num_registros;


        //Se llama a la función 
        $alumnos_registrados = $alumnoObj->generarListaAlumnosRegistrados($name, $email, $empezar_desde, $num_registros);


        //Construir la parte de la consulta SQL para los filtros
            $where = "WHERE 1=1";
                if (!empty($name)) {
                    $where .= " AND nombre LIKE :nombre";
                }
                if (!empty($email)) {
                    $where .= " AND email = :email";
                }

        // Contar el número total de filas para la paginación
        $consulta_count = $conexion->prepare("SELECT COUNT(*) FROM alumnos $where");

        if (!empty($name)) {
            $consulta_count->bindValue(":nombre", "%" . $name . "%");
        }
        if (!empty($email)) {
            $consulta_count->bindValue(":email", $email);
        }

        $consulta_count->execute();
        $num_filas = $consulta_count->fetchColumn();

        // Calcular el número total de páginas
        $num_paginas = ceil($num_filas/$num_registros);


        
    } catch (Exception $e) {
        die("Error al obtener las la lista de alumnos registrados: " . $e->getMessage());
    }



?>
