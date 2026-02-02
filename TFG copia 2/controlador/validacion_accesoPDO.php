
   <?php
      
      
        require "../modelo/conexionPDO.php";
        require "../modelo/alumnos.php";
        require "../modelo/profesores.php";

        //Conexión a la base de datos
        $baseDatos= new BaseDatos();
        $conexion=$baseDatos->CrearConexion();

         //Se instancian las clases
         $alumnoObj = new Alumno($conexion);
         $profesorObj = new Profesor($conexion);


         try{

            if(isset($_POST["submit"])){
   
               //Se usa htmlentities y addslashes para escapar caracteres no permitidos que haya introducido el usuario y evitar inyección
               $email=htmlentities(addslashes($_POST["email"]));
               $password=htmlentities(addslashes($_POST["password"]));
               
               //Se hace la llamada a las funciones que obtienen los datos de los usuarios
               $alumno = $alumnoObj->consultarDatosAlumno($email);
               $profesor = $profesorObj->consultarDatosProfesor($email);

               
                  //Si el usuario es alumno se redirige al panel de alumnos
                  if($alumno && password_verify($password, $alumno['contraseña'])){
   
                        session_start();
                        $_SESSION["usuario_alumno"]=$email;
   
                        header("location:../vista/panel_alumnos.php");
                        exit();
   
                  //Si el usuario es profesor se redirige al panel de profesores
                  } else if($profesor && password_verify($password, $profesor['contraseña'])) {
   
                        session_start();
                        $_SESSION["usuario_profesor"]=$email;
   
                        header("location:../vista/panel_profesores.php");
                        exit();
   
                  }else {
                           header("location:../vista/login.php?error=1");
                           exit();
                     }
            } 
         }catch(Exception $e){
   
            die("Error:" . $e->getMessage());
         }

   ?>
