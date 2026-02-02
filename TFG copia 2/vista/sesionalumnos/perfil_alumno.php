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
    <title>Perfil</title>
</head>
<?php

    require "../../modelo/conexionPDO.php";
    require "../../modelo/alumnos.php";

    session_start();

    if(!isset($_SESSION["usuario_alumno"])){

        header ("location:login.php");
    }
    //Conexión con la BBDD
       $baseDatos= new BaseDatos();
       $conexion=$baseDatos->CrearConexion();

    //Se instancia objeto de la clase Alumno y se llama a la función consultarDatosAlumno
       $alumnoObj = new Alumno($conexion);
       $email_alumno = $_SESSION["usuario_alumno"];
       $datos_alumno = $alumnoObj->consultarDatosAlumno($email_alumno);

    //Mensajes de confirmación y de erorr para el cambio de contraseña
    if (isset($_GET['success']) && $_GET['success'] == 1) {

        echo "<script>alert('Tu contraseña ha sido modificada correctamente');</script>";
    } elseif (isset($_GET['error']) && $_GET['error'] == 1) {

        echo "<script>alert('Vuelve a escribir tu nueva contraseña');</script>";
    } elseif (isset($_GET['error']) && $_GET['error'] == 2) {

        echo "<script>alert('Tu antigua contraseña es errónea');</script>";
    } elseif (isset($_GET['error']) && $_GET['error'] == 3) {

        echo "<script>alert('Se ha producido un error');</script>";
    }



?>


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
            <div class="div_2columnas">
                <div>
                <h2>Tus datos personales</h2>
                    <table>
                        <tr>
                            <td style="font-weight: bold;">Nombre: </td>
                            <td><?php echo $datos_alumno['nombre']; ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold;">Correo electrónico: </td>
                            <td><?php echo $datos_alumno['email']; ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold;">Saldo disponible: </td>
                            <td><?php echo $datos_alumno['bono']; ?></td>
                        </tr>
                    </table>
                </div>
                <div>
                <h2>Cambiar contraseña</h2>
                <form action="../../controlador/cambiar_contrasena.php" method="POST">
                    <label for="contrasena_actual">Contraseña actual:</label>
                    <input type="password" id="contrasena_actual" name="contrasena_actual" required><br>
                    <label for="nueva_contrasena">Nueva contraseña:</label>
                    <input type="password" id="nueva_contrasena" name="nueva_contrasena" required><br>
                    <label for="confirmar_contrasena">Confirmar nueva contraseña:</label>
                    <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" required><br>
                    <button type="submit">Cambiar contraseña</button>
                </form>
                </div>
            </div>
            </section>
        <footer>
            <p>&copy; 2024 Escuela de Baile</p>
        </footer>
</body>
</html>