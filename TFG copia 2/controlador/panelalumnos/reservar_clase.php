<?php
session_start();

if(isset($_GET['id_clase'])) {
    
    $idClase = $_GET['id_clase'];
    $email_usuario = $_SESSION["usuario_alumno"];
    

    require "../../modelo/conexionPDO.php";
    require "../../modelo/reservas.php";
    

    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    $reservaObj= new Reserva($conexion);


    try{
        $reservaObj->reservarClase($idClase,$email_usuario);

        // Redirigir al panel de alumnos
        header("Location: ../../vista/panel_alumnos.php?success=1");
        exit();

    }catch(PDOException $e){

        // Redirigir si hay algun problema
        header("Location: ../../vista/panel_alumnos.php?error=1");
        exit();
    }

 
} else {
    // Si no se recibieron los datos necesarios, redirigir a la página de alumnos registrados
    header("Location: ../../vista/panel_alumnos.php?error=2");
    exit();
}
?>