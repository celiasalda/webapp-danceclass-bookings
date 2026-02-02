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
    <title>Iniciar sesión</title>
</head>
<body>
    <?php 
        include "../controlador/validacion_accesoPDO.php";

        //Se lanza un alert si el usuario o contraseña son incorrectos
        if (isset($_GET['error']) && $_GET['error'] == 1) {
            echo "<script>alert('Usuario o contraseña incorrectos');</script>";
        }
        ?>
        <header>
            <nav>
                <ul>
                    <li><a href="../index.php">Volver a página de inicio</a></li>

                </ul>
            </nav>
        </header>
        <section>
        <div id="login" class="contenedor-formulario-ajustado">
        <h1>Iniciar Sesión</h1>
        <form action="../controlador/validacion_accesoPDO.php" method="post" name="inicio_sesion" id="inicio_sesion">      
               <ul>
                    <li>
                        <label for="email">Correo electrónico:</label>
                        <input type="email" id="email" name="email">
                    </li>
                    <li>
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password">
                    </li>
                    <li>
                        <input type="submit" value="Iniciar sesión" id="submit" name="submit">
                        <p>¿Todavía no eres alumno?<br>Regístrate <a href="./form_registro.php" id="a.registro">aquí</a></p>
                    </li>

               </ul>
        </form>
        </div>
        </section>
        <footer>
        <p>&copy; 2024 Madrid Dance Studio</p>
    </footer>
</body>
</html>