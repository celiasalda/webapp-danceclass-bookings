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
    <link rel="stylesheet" href="../css/styles.css">
    <title>Madrid Dance Studio</title>
</head>
<?php
    require "../modelo/conexionPDO.php";
    require "../modelo/profesores.php";
    
    session_start();

    if(!isset($_SESSION["usuario_profesor"])){

        header ("location:login.php");
    }

    //Conexión a la base de datos
    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    //Creación objeto Profesor para obtener los datos del usuario
    $email_usuario=$_SESSION["usuario_profesor"];
    $profesor = new Profesor($conexion);
    $nom_usuario = $profesor->obtenerNombreProfesor($email_usuario);

    //Se incluye el archivo PHP que obtiene los datos para generar la tabla
    require "../controlador/consulta_clases.php";

?>
 
<script>
function eliminarClase(idClase) {
    if (confirm("¿Estás seguro de que deseas eliminar esta clase?")) {
        // Redirecciona a eliminar_clase.php con el ID de la clase como parámetro
        window.location.href = "../controlador/panelprofesores/eliminar_clase.php?id_clase=" + idClase;
    }
}
</script>

<body>
        <header>
            <nav>
                <ul>
                    <li><a href="panel_profesores.php">Clases</a></li>
                    <li><a href="sesionprofesores/alumnos_registrados.php">Alumnos</a></li>
                    <li><a href="sesionprofesores/perfil_profesor.php">Perfil</li>
                    <li><a href="../controlador/cierresesion.php">Cerrar sesión</a></li>

                </ul>

            </nav>
        </header>
            <div>
                <div class="h2_bienvenida_panel">
                <h2>¡Hola, <?php echo $nom_usuario['nombre'];?>!</h1>
                <p>Haz click <a href="#crear_clase">aquí</a> si deseas crear una nueva clase</p>
                </div>
            </div>
            <div class="contenedor-tabla-clases">
                    <div class="form-filtro-busqueda">
                        <form action="" method="GET">
                            <label for="fecha">Fecha:</label>
                            <input type="date" id="fecha" name="fecha">
                            <label for="profesor">Profesor:</label>
                            <select id="profesor" name="profesor">
                                <option value="">Todos</option>
                                <?php foreach($profesores as $profesor): ?>
                                    <option value="<?php echo $profesor['email']; ?>"><?php echo $profesor['nombre']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit">Filtrar</button>
                        </form>
                    </div>
                    <table class="tabla-clases">
                        <tr>
                            <th style="display: none;"></th>
                            <th>Clase</th>
                            <th>Día y Hora</th>
                            <th>Profesor</th>
                            <th>Reservas</th>
                            <th>Aforo</th>
                        </tr>
                        <?php
                            foreach($registros as $clase):
                        ?>
                        <tr>
                            <td style="display: none;"><input type="hidden" value="<?php echo $clase['id'];?>" name="id_clase"></td>
                            <td><?php echo $clase['clase']; ?></td>
                            <td><?php echo $clase['dia_hora']; ?></td>
                            <td><?php echo $clase['nombre']; ?></td>
                            <td><a href="sesionprofesores/lista_alumnos_reserva.php?id_clase=<?php echo $clase['id_clase']; ?>&nom_clase=<?php echo $clase['clase']; ?>&fecha_clase=<?php echo $clase['dia_hora']; ?>"><?php echo $clase['reservas']; ?></a></td>
                            <td><?php echo $clase['aforo']; ?></td>
                            <td><a href="sesionprofesores/editar_clase.php?id=<?php echo $clase['id_clase']; ?>">Editar</a></td>
                            <td><input type="button" value="Eliminar" name="btn_elim" onclick="eliminarClase(<?php echo $clase['id_clase']; ?>)"></td>
                        </tr>
                        <?php
                            endforeach;
                        ?>
                    </table>
                    <div class="paginacion">
                    <p><?php  //--------------Paginación--------------

                            for($i=1; $i<=$num_paginas; $i++){

                                echo "<a href='?pagina=" . $i . "'>" . $i . "</a>";
                            }
                    ?></p>
                    </div>
                </div>
                <div id="crear_clase" class="contenedor-formulario-ajustado">
                    <h2>Crear nueva clase</h2>
                    <form action="../controlador/panelprofesores/crear_clase.php" method="POST">
                        <label for="nombre">Nombre de la clase:</label>
                        <input type="text" id="nombre" name="nombre" required>
                        <label for="dia_hora">Día y Hora:</label>
                        <input type="datetime-local" id="dia_hora" name="dia_hora" required>
                        <label for="profesor">Profesor:</label>
                            <select id="profesor" name="profesor" required>
                                <?php foreach($profesores as $profesor): ?>
                                    <option value="<?php echo $profesor['email']; ?>" selected>
                                        <?php echo $profesor['nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select><br>
                        <label for="aforo">Aforo:</label>
                        <input type="number" id="aforo" name="aforo" required>
                        <button type="submit" name="crear_clase">Crear clase</button>
                    </form>
                </div>
        <footer>
            <p>&copy; 2024 Madrid Dance Studio</p>
        </footer>                  
</body>
</html>