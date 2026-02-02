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
    <title>Reservas</title>
</head>
<?php

    require "../../modelo/conexionPDO.php";
    require "../../controlador/panelalumnos/consultar_reservas.php";


    if(!isset($_SESSION["usuario_alumno"])){

        header ("location:login.php");
    }


?>
<script>
    //Script que lanza un mensaje de confirmación antes de anular una reserva
    function anularReserva(idReserva,idClase,nomClase,fechaClase) {
        if (confirm("¿Estás seguro de que deseas anular la reserva de la clase de " + nomClase + " del día " + fechaClase + "?")) {

            window.location.href = "../../controlador/panelalumnos/anular_reserva.php?id_reserva=" + idReserva + "&id_clase=" + idClase;
        }
    }
</script>

<body>
        <header>
            <nav>
                <ul>
                    <li><a href="../panel_alumnos.php">Clases</a></li>
                    <li><a href="reservas_alumno.php">Reservas</a></li>
                    <li><a href="perfil_alumno.php">Perfil</a></li>
                    <li><a href="../../controlador/cierresesion.php">Cerrar sesión</a></li>

                </ul>

            </nav>
        </header>
        <section>
        <div>
        <h2>Tus clases reservadas</h2>

        </div>
        <?php if (!empty($reservas_usuario)): ?>

            <table class="tabla-clases">
                <tr>
                    <th>Clase</th>
                    <th>Día y Hora</th>
                    <th>Profesor</th>
                    <th></th>
                </tr>
                <?php foreach ($reservas_usuario as $reserva): ?>
                <tr>
                    <td><?php echo $reserva['clase']; ?></td>
                    <td><?php echo $reserva['dia_hora']; ?></td>
                    <td><?php echo $reserva['nombre_profesor']; ?></td>
                    <td>
                        <button class="boton-tabla" type="button" value="Anular" name="btn_anular"
                        onclick="anularReserva('<?php echo $reserva['id_reserva'];?>','<?php echo $reserva['id_clase'];?>','<?php echo $reserva['clase'];?>','<?php echo $reserva['dia_hora'];?>')">
                        Anular reserva</button>

                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <p class="paginacion"><?php  //--------------Paginación--------------

                    for($i=1; $i<=$num_paginas; $i++){

                        echo "<a href='?pagina=" . $i . "'>" . $i . "</a>";
                    }
            ?></p>

        <?php else: ?>
        <div>
            <p>No tienes clases reservadas</p>
            <p>¿Quieres reservar una clase? Haz click <a href="../panel_alumnos.php">aquí</a></p>
        </div>
        <?php endif; ?>
        </section>
        <footer>
            <p>&copy; 2024 Escuela de Baile</p>
        </footer>
</body>
</html>