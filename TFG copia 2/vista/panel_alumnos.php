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

    session_start();

    if(!isset($_SESSION["usuario_alumno"])){

        header ("location:login.php");
        exit();
    }

   
    require "../modelo/conexionPDO.php";
    require "../modelo/alumnos.php";

    //Conexión
    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    //Obtención datos del usuario
    $alumnoObj = new Alumno($conexion);
    $email_alumno = $_SESSION["usuario_alumno"];

    $datos_alumno = $alumnoObj->consultarDatosAlumno($email_alumno);

    if($datos_alumno){
        $nombre_usuario=$datos_alumno['nombre'];
        $bono_usuario=$datos_alumno['bono'];
    } else{
        $nombre_usuario = "Desconocido";
        $bono_usuario = 0;
    }
    

    //Se incluye el archivo PHP que obtiene los datos para generar la tabla
    require "../controlador/consulta_clases.php";

    // Consulta para obtener las clases reservadas por el alumno
    $consulta_clases_reservadas = $conexion->prepare("SELECT id_clase FROM reservas WHERE email_alumno = :email_alumno");
    $consulta_clases_reservadas->bindParam(":email_alumno", $email_alumno);
    $consulta_clases_reservadas->execute();
    $clases_reservadas = $consulta_clases_reservadas->fetchAll(PDO::FETCH_COLUMN);

?>
<body>
        <header>
            <nav>
                <ul>
                    <li><a href="panel_alumnos.php">Clases</a></li>
                    <li><a href="sesionalumnos/reservas_alumno.php">Reservas</a></li>
                    <li><a href="sesionalumnos/perfil_alumno.php">Perfil</a></li>
                    <li><a href="../controlador/cierresesion.php">Cerrar sesión</a></li>

                </ul>

            </nav>
        </header>
        <div>
                
                <h2 class="h2_bienvenida_panel">¡Hola, <?php echo $nombre_usuario;?>! Tu bono es de: <?php echo $bono_usuario;?> clases</h2>
        
            </div>
            <div class="contenedor-tabla-clases">
            <h3>Clases disponibles para reservar</h3>
            <!--Formulario para los filtros de búsqueda-->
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
            <!--Tabla donde aparecen las clases para reservar-->
            <table class="tabla-clases">
                <tr>
                    <th>Clase</th>
                    <th>Día y Hora</th>
                    <th>Profesor</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($registros as $clase): ?>
                <tr>
                    <td><?php echo $clase['clase']; ?></td>
                    <td><?php echo $clase['dia_hora']; ?></td>
                    <td><?php echo $clase['nombre']; ?></td>
                    <!--Si la clase ya está reservada por el alumno se muestra en pantalla-->
                    <td>  <?php if (in_array($clase['id_clase'], $clases_reservadas)): ?>
                           <span style="color: #BCBCBC;">Reservada</span>
                    <!--Si la clase no está reservada por el alumno aparecerá el botón para reservar-->
                        <?php else: ?>
                        <button type="button" value="Reservar" name="btn_reservar" 
                        onclick="<?php if ($clase['reservas'] >= $clase['aforo']) { 
                                        echo 'alert(\'El aforo está completo\')'; } 
                                    else if ($bono_usuario <= 0) { 
                                        echo 'alert(\'No tienes saldo disponible para reservar esta clase, ¡Ponte en contacto con la escuela y adquiere un bono!\')'; 
                                    } else { 
                                        echo 'reservarClase(' . $clase['id_clase'] . ', \'' . $clase['clase'] . '\', \'' . $clase['dia_hora'] . '\')'; } ?>"
                        >Reservar</button>
                        <?php endif; ?>                                                                            
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <div class="paginacion">
                <p><?php  //--------------Paginación--------------

                    for($i=1; $i<=$num_paginas; $i++){

                        echo "<a href='?pagina=" . $i . "'>" . $i . "</a>";
                    }
                    ?></p>
            </div>
        </div>

        <footer>
            <p>&copy; 2024 Escuela de Baile</p>
        </footer>
</body>
<script>
//Script que lanza un mensaje de confirmación antes de realizar la reserva
function reservarClase(idClase,nomClase,fechaClase) {
    if (confirm("¿Estás seguro de que deseas reservar la clase de " + nomClase + " del día " + fechaClase + "?")) {
        
       window.location.href = "../controlador/panelalumnos/reservar_clase.php?id_clase=" + idClase;
    }
}
</script>
</html>