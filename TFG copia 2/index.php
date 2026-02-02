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
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <title>Madrid Dance Studio</title>
</head>
<body>
    <header>
            <nav>
                <ul>
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#cursos">Cursos</a></li>
                    <li><a href="#precios">Precios</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                    <li><a style="color:white"href="vista/login.php">Iniciar sesión</a></li>
                </ul>
            </nav>
    </header>
    <section id="inicio">
        <h1>MADRID DANCE STUDIO</h1>
        <h2>Entrena bailando. Baila disfrutando.</h2>
        <a href="vista/form_registro.php" class="boton">Regístrate</a>
    </section>

    <section id="cursos">
        <h2>Nuestros Cursos</h2>
        <p>Explora nuestros cursos de baile para todos los niveles y edades.</p>
        <div class="div_3columnas">
            <div>
                <h3>Estilos urbanos</h3>
                <img src="css/imagenes/urbano.jpg" alt="">
                <p>Aprende diversidad de estilos urbanos. Dancehall, Hip Hop, Afrofusión...</p>
            </div>
            <div>
                <h3>Clásico y contemporáneo</h3>
                <img src="css/imagenes/contemporaneo.jpg" alt="">
                <p>Técnica clásica y danza contemporánea para todos los niveles</p>
            </div>
            <div>
                <h3>Baile social</h3>
                <img src="css/imagenes/baile_social.jpg" alt="">
                <p>Aprende salsa y bachata con los mejores docentes de la ciudad</p>
            </div>
        </div>     
    </section>

    <section id="precios">
        <h2>Precios</h2>
        <p>En nuestra escuela funcionamos a través de la compra de bonos de clases para que puedas venir a formarte con nosotros cuando quieras.<br>
            Haz el pago presencialmente en la escuela o a través de transferencia bancaria<br> ¡Ponte en contacto con nosotros y te contamos cómo!</p>
        <table>
            <th>BONO</th>
            <th>PRECIO</th>
            <tr>
                <td>1 clase</td>
                <td>10€</td>
            </tr>
            <tr>
                <td>4 clases</td>
                <td>35€</td>
            </tr>
            <tr>
                <td>8 clases</td>
                <td>60€</td>
            </tr>
            <tr>
                <td>12 clases</td>
                <td>80€</td>
            </tr>
        </table>
    </section>

    <section id="contacto">
        <h2>Contacto</h2>
        <p>¡Contáctanos para más información!</p>
        <div class="div_3columnas">
            <div>
                <img src="css/imagenes/telefono.png" alt="">
                <h3>Teléfono</h3>
                <p>+34 000 000 000</p>
            </div>
            <div>
                <img src="css/imagenes/correo-electronico.png" alt="">
                <h3>Correo electrónico</h3>
                <p>hola@madriddancestudio.com</p>
            </div>
            <div>
                <img src="css/imagenes/alfiler.png" alt="">
                <h3>Dirección</h3>
                <p>Calle XXXX <br>0000 Madrid</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Madrid Dance Studio</p>
    </footer>

</body>
</html>