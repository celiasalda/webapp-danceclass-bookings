<?php

    require_once "../../modelo/conexionPDO.php";
    require_once "../../modelo/reservas.php";

    session_start();

    try{
        //Crear conexión con la BBDD
        $baseDatos= new BaseDatos();
        $conexion=$baseDatos->CrearConexion();

        //Crear el objeto de la clase Reserva
        $reservaObj= new Reserva($conexion);

        ///Se almacena el email del usuario en una variable
        $email_usuario=$_SESSION["usuario_alumno"];
        //Variable que recoge el num registros que queremos que se muestren en la paginación
        $num_registros = 7;
        //Variable que inidica en que página de nuestra paginación nos encontramos
        $pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
        //Variable que indica desde qué registro queremos que se muestren los resultados
        $empezar_desde = ($pagina - 1) * $num_registros;

        //Se llama a la función 
        $reservas_usuario = $reservaObj->obtenerReservasAlumno($email_usuario, $empezar_desde, $num_registros);



        // Contar el número total de filas para la paginación
        $consulta_count = $conexion->prepare("SELECT COUNT(*) FROM reservas  INNER JOIN clases ON reservas.id_clase = clases.id_clase WHERE email_alumno = :email AND clases.dia_hora >= CURRENT_TIMESTAMP");

        $consulta_count->bindParam(":email", $email_usuario);
    
        $consulta_count->execute();
        $num_filas = $consulta_count->fetchColumn();

        // Calcular el número total de páginas
        $num_paginas = ceil($num_filas/$num_registros);


        
    } catch (Exception $e) {
        die("Error al obtener las reservas: " . $e->getMessage());
    }



?>