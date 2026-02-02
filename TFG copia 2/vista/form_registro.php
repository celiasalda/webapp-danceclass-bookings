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
    <title>¡Regístrate!</title>
</head>
<body>
        <?php 
        include "../controlador/registroalumnos.php";

        if (isset($_GET['error']) && $_GET['error'] == "Cuenta_existente") {

            echo "<script>alert('Este correo electrónico ya está en uso');</script>";
        } elseif (isset($_GET['error']) && $_GET['error'] == "Error") {

            echo "<script>alert('Se ha producido un error');</script>";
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
        <div id="form_registro" class="contenedor-formulario-ajustado">
        <h1>Registro</h1>
        <form action="../controlador/registroalumnos.php" method="post" name="inicio_sesion" id="inicio_sesion">      
               <ul>
                    <li>
                        <label for="nombre">Nombre completo:</label>
                        <input type="text" id="nombre" name="nombre" required>
                    </li>
                    <li>
                        <label for="email">Correo electrónico:</label>
                        <input type="email" id="email" name="email" required>
                    </li>
                    <li>
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" required>
                    </li>
                    <li>
                        <input type="submit" value="Regístrate" id="submit" name="submit">
                    </li>

               </ul>
        </form>
        </div>
        </section>
        <footer>
        <p>&copy; 2024 Escuela de Baile</p>
    </footer>
</body>
</html>