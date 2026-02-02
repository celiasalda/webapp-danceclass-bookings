
    <?php
        
        require "../modelo/conexionPDO.php";
        require "../modelo/alumnos.php";

        //Conexión a la base de datos
        $baseDatos= new BaseDatos();
        $conexion=$baseDatos->CrearConexion();

        //Se crea un objeto de la clase alumnos
        $alumnoObj = new Alumno($conexion);
    

         if(isset($_POST["submit"])){

                //ucwords convierte el 1er caracter de cada palabra de un string en mayúsculas
                $nombre=ucwords(strtolower($_POST["nombre"]));
                $email=$_POST["email"];
                $password=$_POST["password"];
                

                //Se buscan coincidencias en la base de datos con el email introducido
                $buscarCoincidencias = $alumnoObj->consultarDatosAlumno($email);

                //Comprobación de que el registro no ha sido creado anteriormente, si está creado se redirige con un error
                if($buscarCoincidencias){

                    header("location:../vista/form_registro.php?error=Cuenta_existente");
                    exit();

                }
                
                //Se encripta la contraseña para mayor seguridad
                $hash_contrasena = password_hash($password, PASSWORD_DEFAULT);
                
                
                //Se llama a la función registrarAlumno
                $registro = $alumnoObj->registrarAlumno($nombre, $email, $hash_contrasena);

                //Si el registro es exitoso se envía al usuario a la página de login y si hay otro error se redirige con un mensaje de error
                    if ($registro){

                        header("location:../vista/login.php");
                        exit();

                    } else {

                        header("location:../vista/form_registro.php?error=Error");
                        exit();
                    }

         }
        
         
         $conexion=$baseDatos->FinConexion();


        


    ?>
