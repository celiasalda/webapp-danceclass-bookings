<?php
    session_start();

    require "../modelo/conexionPDO.php";
    require "../modelo/usuario.php";

    //Conexión a la base de datos
    $baseDatos= new BaseDatos();
    $conexion=$baseDatos->CrearConexion();

    //Instanciamos objeto de la clase Usuario
    $UsuarioObj = new Usuario($conexion);


        // Comprobamos si el usuario está logueado como profesor
        if (isset($_SESSION["usuario_profesor"])) {
            $tipo_usuario = "profesores";
            $email_usuario = $_SESSION["usuario_profesor"];
        } 
        // Comprobamos si el usuario está logueado como alumno
        elseif (isset($_SESSION["usuario_alumno"])) {
            $tipo_usuario = "alumnos";
            $email_usuario = $_SESSION["usuario_alumno"];

        } else {

            header("location:../vista/login.php");
            exit(); 
        }



    // Obtener las contraseñas enviadas desde el formulario
    $contrasena_actual = $_POST['contrasena_actual'];
    $nueva_contrasena = $_POST['nueva_contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];

        // Verificar si la nueva contraseña y la confirmación coinciden
        if (isset($_SESSION["usuario_profesor"])){
            if($nueva_contrasena != $confirmar_contrasena) {
                header("Location: ../vista/sesionprofesores/perfil_profesor.php?error=1");
                exit();
                }
            }


        if (isset($_SESSION["usuario_alumno"])){
            if($nueva_contrasena != $confirmar_contrasena) {
            header("Location: ../vista/sesionalumnos/perfil_alumno.php?error=1");
                exit();
                }
            }
    
    
    $CambioContrasena = $UsuarioObj->cambiarContrasena($contrasena_actual, $nueva_contrasena, $tipo_usuario, $email_usuario);

   
        if ($CambioContrasena) {
            if (isset($_SESSION["usuario_profesor"])){
                
                    header("Location: ../vista/sesionprofesores/perfil_profesor.php?success=1");
                    exit();   
            }
            
            if (isset($_SESSION["usuario_alumno"])){
                
                    header("Location: ../vista/sesionalumnos/perfil_alumno.php?success=1");
                    exit();
                }
            
        } else {
            if (isset($_SESSION["usuario_profesor"])){
                
                header("Location: ../vista/sesionprofesores/perfil_profesor.php?error=3");
                exit();   
        }

        if (isset($_SESSION["usuario_alumno"])){
            
                header("Location: ../vista/sesionalumnos/perfil_alumno.php?error=3");
                exit();
            }
    }


?>