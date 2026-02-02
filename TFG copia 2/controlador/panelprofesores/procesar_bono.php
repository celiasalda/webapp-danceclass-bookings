<?php

if(isset($_GET['email']) && isset($_GET['bono'])) {
    
    $email = $_GET['email'];
    $bono = $_GET['bono'];

    
    require "../../modelo/conexionPDO.php";
    require "../../modelo/alumnos.php";

    //Conexión con la base de datos
    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    //Se crea objeto de la clase Alumno
    $alumnoObj = new Alumno ($conexion);

    // Se llama a la función cargarSaldo()
    try{
        $alumnoObj->cargarSaldo($email,$bono);

        // Redirigir al panel de alumnos
        header("Location: ../../vista/sesionprofesores/alumnos_registrados.php?success=1");
        exit();

    }catch(PDOException $e){

        // Redirigir si hay algun problema
        header("Location: ../../vista/sesionprofesores/alumnos_registrados.php?error=1");
        exit();
    }

} else {
    // Si no se recibieron los datos necesarios, redirigir a la página de alumnos registrados
    header("Location: ../../vista/sesionprofesores/alumnos_registrados.php?error=2");
    exit();
}
?>