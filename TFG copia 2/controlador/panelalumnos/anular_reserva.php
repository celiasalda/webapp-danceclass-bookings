<?php
session_start();

if(isset($_GET['id_reserva']) && isset($_GET['id_clase'])) {
    
    $id_reserva = $_GET['id_reserva'];
    $id_clase = $_GET['id_clase'];
    $email_usuario = $_SESSION["usuario_alumno"];
    
    
    require "../../modelo/conexionPDO.php";
    require "../../modelo/reservas.php";
    
    //Conexión a la base de datos
     $baseDatos= new BaseDatos();
     $conexion=$baseDatos->CrearConexion();

    //Se instancia la clase Reserva
    $reservaObj = new Reserva($conexion);

    try{
        $reservaObj->anularReserva($id_reserva, $id_clase, $email_usuario);

        // Redirigir al panel de alumnos
        header("Location: ../../vista/sesionalumnos/reservas_alumno.php?success=1");
        exit();

    }catch(PDOException $e){

        // Redirigir si hay algun problema
        header("Location: ../../vista/sesionalumnos/reservas_alumno.php?error=1");
        exit();
    }
 
} else {
    // Si no se recibieron los datos necesarios, redirigir a la página de alumnos registrados
    header("Location: ../../vista/sesionalumnos/reservas_alumno.php?error=2");
    exit();
}
?>

