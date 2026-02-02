<?php
// Verificar si se recibieron los datos del formulario
if(isset($_POST['id_clase'], $_POST['nombre'], $_POST['dia_hora'], $_POST['aforo'])) {
    // Obtener los datos del formulario
    $id_clase = $_POST['id_clase'];
    $nombre = $_POST['nombre'];
    $dia_hora = $_POST['dia_hora'];
    $profesor = $_POST['profesor'];
    $aforo = $_POST['aforo'];

    
    require "../../modelo/conexionPDO.php";
    require "../../modelo/clases.php";

    //Conexión con BBDD
    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    //Creación objeto Clase
    $claseObj = new Clase ($conexion);

    // Se llama a la función editarClase()
    try{
        $claseObj->editarClase($id_clase, $nombre, $dia_hora, $profesor, $aforo);

        // Redirigir al panel de profesores
        header("Location: ../../vista/panel_profesores.php?success=1");
        exit();

    }catch(PDOException $e){

        // Redirigir si hay algun problema
        header("Location: ../../vista/panel_profesores.php?error=1");
        exit();
    }

} else {
    // Si no se recibieron los datos del formulario, redirigir a alguna página o mostrar un mensaje de error
    header("Location: ../../vista/panel_profesores.php");
    exit;
}
?>