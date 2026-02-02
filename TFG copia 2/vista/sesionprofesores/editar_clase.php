<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--Fuentes Google Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!--Hoja de estilos-->
    <link rel="stylesheet" href="../../css/styles.css">
    <title>Editor de clases</title>
</head>
<?php

session_start();

if(!isset($_SESSION["usuario_profesor"])){

    header ("location:login.php");
}

// Verificar si se recibió el ID de la clase
    if(isset($_GET['id'])) {
        $id_clase = $_GET['id'];
        
    
        require "../../modelo/conexionPDO.php";
        $baseDatos= new BaseDatos();
        $conexion=$baseDatos->CrearConexion();

        $consulta = $conexion->prepare("SELECT * FROM clases WHERE id_clase = :id_clase");
        $consulta->bindParam(":id_clase", $id_clase);
        $consulta->execute();
        $clase = $consulta->fetch(PDO::FETCH_ASSOC);


        // Comprobar si se encontró la clase
        if($clase) {
            // La clase existe, obtener la lista de profesores de la base de datos
            $consulta_profesores = $conexion->query("SELECT * FROM profesores");
            $profesores = $consulta_profesores->fetchAll(PDO::FETCH_ASSOC);
        
    ?>
    <body>
    <header>
        <nav>
            <ul>
                <li><a href="../panel_profesores.php">Clases</a></li>
                <li><a href="alumnos_registrados.php">Alumnos</a></li>
                <li><a href="perfil_profesor.php">Perfil</a></li>
                <li><a href="../../controlador/cierresesion.php">Cerrar sesión</a></li>

            </ul>

        </nav>
    </header>
    <div class="contenedor-formulario-ajustado">
    <h1>Editar Clase</h1>
        <form action="../../controlador/panelprofesores/procesar_edicion_clase.php" method="POST">
                <input type="hidden" name="id_clase" value="<?php echo $clase['id_clase']; ?>">
                <label for="nombre">Nombre de la clase:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo $clase['clase']; ?>" required><br>
                <label for="dia_hora">Día y Hora:</label>
                <input type="datetime-local" id="dia_hora" name="dia_hora" value="<?php echo date('Y-m-d\TH:i', strtotime($clase['dia_hora'])); ?>" required><br>
                <label for="profesor">Profesor:</label>
                <select id="profesor" name="profesor" required>
                    <?php foreach($profesores as $profesor): ?>
                        <option value="<?php echo $profesor['email']; ?>" <?php if($profesor['email'] === $clase['profesor']) echo 'selected'; ?>>
                            <?php echo $profesor['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select><br>
                <label for="aforo">Aforo:</label>
                <input type="number" id="aforo" name="aforo" value="<?php echo $clase['aforo']; ?>" required><br>
                <input type="submit" value="Guardar cambios">
        </form>
    </div>
    <footer>
        <p>&copy; 2024 Madrid Dance Studio</p>
    </footer>
    </body>
    </html>
    <?php
            exit; // Termina el script después de mostrar el formulario
        } else {
            // Si no se encuentra la clase, redirigir a algún lugar o mostrar un mensaje de error
            header("Location: ../panel_profesores.php");
            exit;
        }
} else {
    // Si no se recibió el ID de la clase, redirigir a algún lugar o mostrar un mensaje de error
    header("Location: ../panel_profesores.php");
    exit;
}
?>