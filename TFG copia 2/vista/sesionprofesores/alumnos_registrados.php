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
    <title>Alumnos registrados</title>
</head>
<?php

        require_once "../../controlador/panelprofesores/consulta_alumnos.php";


    //Mensajes de confirmación y de erorr para la función añadir bono
        if (isset($_GET['success']) && $_GET['success'] == 1) {

            echo "<script>alert('Bono actualizado con éxito');</script>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 1) {
    
            echo "<script>alert('Se ha producido un error');</script>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 2) {
    
            echo "<script>alert('Se ha producido un error. No se han recibido los datos en el servidor');</script>";
        }
   
?>

<!--SCRIPT DE CONFIRMACIÓN PARA EL UPDATE-->
<script>
function anadirBono(nombre, email) {
    var bono = document.getElementById(email).value;
    if (confirm("¿Estás seguro de que deseas añadir " + bono + " clase(s) al bono de " + nombre + "?")) {
        window.location.href = "../../controlador/panelprofesores/procesar_bono.php?email=" + email + "&bono=" + bono;
    }
}
</script>
 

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
                <h2>Alumnos registrados</h2>
            </div>
            <div class="contenedor-tabla-clases">
                <!-- Filtro de búsqueda -->
                <div class="form-filtro-busqueda">
                    <form action="" method="GET">
                        <label for="name">Nombre:</label>
                        <input type="text" id="name" name="name">
                        <label for="email">Correo electrónico:</label>
                        <input type="email" id="email" name="email">
                        <button type="submit">Buscar</button>
                    </form>
                </div>
                <!-- Tabla alumnos registrados -->
                <table class="tabla-clases tabla-alumnos-registrados">
                    <tr>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Bono</th>
                    </tr>
                    <?php
                        foreach($alumnos_registrados as $alumno):
                    ?>
                    <tr>
                        <td><?php echo $alumno->nombre; ?></td>
                        <td><?php echo $alumno->email; ?></td>
                        <td><?php echo $alumno->bono; ?></td>
                        <td> <form method="GET" action="procesar_bono.php">
                            <input style="display: none;" type="hidden" name="email" value="<?php echo $alumno->email; ?>">
                            <select name="bono" id="<?php echo $alumno->email; ?>">
                                <option value="0" selected></option>
                                <option value="1">1</option>
                                <option value="4">4</option>
                                <option value="8">8</option>
                                <option value="12">12</option>
                            </select>
                        </td>
                        <td><button type="button" onclick="anadirBono('<?php echo $alumno->nombre; ?>', '<?php echo $alumno->email; ?>')">Añadir bono</button></td>
                            </form>
                    </tr>
                    <?php
                        endforeach;
                    ?>
                </table>
                <!-- Paginación -->
                <div class="paginacion">
                <p><?php

                        for($i=1; $i<=$num_paginas; $i++){

                            echo "<a href='?pagina=" . $i . "'>" . $i . "</a>";
                        }
                ?></p>
                </div>
                </div>
            </div>
        </section>
        <footer>
            <p>&copy; 2024 Madrid Dance Studio</p>
        </footer>
</body>
</html>