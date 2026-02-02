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
    <title>Lista de alumnos</title>
</head>
<?php

    require "../../modelo/conexionPDO.php";
    require "../../modelo/reservas.php";

    session_start();

    if(!isset($_SESSION["usuario_profesor"])){

        header ("location:login.php");
    }
    //Conexión con la BBDD
        $baseDatos= new BaseDatos();
        $conexion=$baseDatos->CrearConexion();

    //Se instancia objeto Reserva

        $reservaObj = new Reserva($conexion);


    if(isset($_GET['id_clase']) && isset($_GET['nom_clase']) && isset($_GET['fecha_clase'])){

    
        $id_clase = $_GET['id_clase'];
        $nom_clase = $_GET['nom_clase'];
        $fecha_clase = $_GET['fecha_clase'];
        $num_lista = 0;
      
        //Se llama a la función obtenerListaAlumnosClase
        $reservas = $reservaObj->obtenerListaAlumnosClase($id_clase);     

    } else {
        // Si no se recibieron los datos necesarios, redirigir a la página de panel de profesores
        header("Location: ../panel_profesores.php?error=1");
        exit();
    }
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
        <section>
            <div>
                <h2>Reservas</h2>
                <p><span style="font-weight: bold;"><?php echo $nom_clase; ?></span><br><?php echo $fecha_clase; ?></p>
            </div>
            <table>
                <tr>
                    <td style="border: none;"></td>
                    <th>Nombre</th>
                    <th>Correo electrónico</th>
                </tr>
                <?php
                    foreach($reservas as $reserva):
                ?>
                <tr>
                    <td><?php echo ++$num_lista; ?>.</td>
                    <td><?php echo $reserva->nombre; ?></td>
                    <td><?php echo $reserva->email; ?></td>

                </tr>
                <?php
                    endforeach;
                ?>
            </table>
        </section>
        <footer>
            <p>&copy; 2024 Madrid Dance Studio</p>
        </footer>
</body>
</html>