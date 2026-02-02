<?php
// Verificar si se recibió el ID de la clase a eliminar
if(isset($_GET['id_clase'])) {

    // Obtener el ID de la clase a eliminar
    $id_clase = $_GET['id_clase'];

    require "../../modelo/conexionPDO.php";
    require "../../modelo/clases.php";

    // Conectar a la base de datos
    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    //Creación objeto Clase
    $claseObj = new Clase ($conexion);

    // Se llama a la función eliminarClase()
    try{
        $claseObj->eliminarClase($id_clase);

        // Redirigir al panel de profesores
        header("Location: ../../vista/panel_profesores.php?success=1");
        exit();

    }catch(PDOException $e){

        // Redirigir si hay algun problema
        header("Location: ../../vista/panel_profesores.php?error=1");
        exit();
    }

} else {
    // Si no se recibió el ID de la clase, mostrar un mensaje de error
    echo "Error: No se proporcionó el ID de la clase.";
}
?>