<?php

    class Usuario {

        protected $conexion;

        public function __construct($baseDatos){
            $this->conexion = $baseDatos;
        }

        public function cambiarContrasena($contrasena_actual, $nueva_contrasena, $tipo_usuario, $email_usuario){

            // Consulta para obtener la contraseña actual del usuario
            $consulta_contrasena = $this->conexion->prepare("SELECT contraseña FROM $tipo_usuario WHERE email = :email");
            $consulta_contrasena->bindParam(":email", $email_usuario);
            $consulta_contrasena->execute();
            $contrasena_db = $consulta_contrasena->fetchColumn();


            if (!password_verify($contrasena_actual, $contrasena_db)) {
                if (isset($_SESSION["usuario_profesor"])){
                    
                    header("Location: ../vista/sesionprofesores/perfil_profesor.php?error=2");
                    exit();   
                }

                if (isset($_SESSION["usuario_alumno"])){
                    
                        header("Location: ../vista/sesionalumnos/perfil_alumno.php?error=2");
                        exit();
                    }
            }

            // Encriptar la nueva contraseña
            $hash_nueva_contrasena = password_hash($nueva_contrasena, PASSWORD_DEFAULT);

            // Actualizar la contraseña en la base de datos
            $consulta_actualizar_contrasena = $this->conexion->prepare("UPDATE $tipo_usuario SET contraseña = :contrasena WHERE email = :email");
            $consulta_actualizar_contrasena->bindParam(":contrasena", $hash_nueva_contrasena);
            $consulta_actualizar_contrasena->bindParam(":email", $email_usuario);

            return $consulta_actualizar_contrasena->execute();

        }
    }