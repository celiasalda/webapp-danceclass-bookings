<?php
session_start();

if(isset($_POST["crear_clase"])) {
    $nombre = $_POST["nombre"];
    $dia_hora = $_POST["dia_hora"];
    $aforo = $_POST["aforo"];
    $profesor = $_POST["profesor"]; 

    
    require "../../modelo/conexionPDO.php";
    require "../../modelo/clases.php";

    // Conexión con la BBDD
    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    //Creación objeto Clase
    $claseObj = new Clase ($conexion);

    // Se llama a la función crearClase()
    try{
        $claseObj->crearClase($nombre, $dia_hora, $profesor, $aforo);

        // Redirigir al panel de profesores
        header("Location: ../../vista/panel_profesores.php?success=1");
        exit();

    }catch(PDOException $e){

        // Redirigir si hay algun problema
        header("Location: ../../vista/panel_profesores.php?error=1");
        exit();
    }

}
?>
