<?php

    require_once "usuario.php";
    
    class Alumno extends Usuario {

        private $nombre_tabla = "alumnos";

        public function __construct($baseDatos){
            parent::__construct($baseDatos);
        }

        public function registrarAlumno($nombre, $email, $hash_contrasena){
            $sql="INSERT INTO " . $this->nombre_tabla . " (nombre, email, contraseña) VALUES (:NOMBRE,:EMAIL,:PASS)";   
            $consulta=$this->conexion->prepare($sql);
            $consulta->execute(array(":NOMBRE"=>$nombre,":EMAIL"=>$email,":PASS"=>$hash_contrasena));
            return $consulta;
        }

        public function consultarDatosAlumno($email){
            $sql = "SELECT * FROM " . $this->nombre_tabla . " WHERE email = :email";
            $consulta = $this->conexion->prepare($sql);
            $consulta->bindParam(":email", $email);
            $consulta->execute();
            $datos_alumno = $consulta->fetch(PDO::FETCH_ASSOC);
            return $datos_alumno;
        }

        public function cargarSaldo($email,$bono) {
            $sql = "UPDATE " . $this->nombre_tabla . " SET bono = bono + :bono WHERE email = :email";
            $consulta = $this->conexion->prepare($sql);
            $consulta->bindParam(":bono", $bono);
            $consulta->bindParam(":email", $email);
            return $consulta->execute();
        }

        public function generarListaAlumnosRegistrados($name, $email, $empezar_desde, $num_registros){
            //Construir la parte de la consulta SQL para los filtros
            $where = "WHERE 1=1";
                if (!empty($name)) {
                    $where .= " AND nombre LIKE :nombre";
                }
                if (!empty($email)) {
                    $where .= " AND email = :email";
                }
            // Consulta SELECT para crear la tabla con filtros
            $sql = "SELECT nombre, email, bono 
                    FROM " . $this->nombre_tabla . " $where 
                    ORDER BY nombre ASC
                    LIMIT :empezar_desde , :num_registros";

            $consulta = $this->conexion->prepare($sql);

            // Asignar valores a los parámetros de la consulta preparada
                if (!empty($name)) {
                $consulta->bindParam(":nombre", $name);
                }
                if (!empty($email)) {
                $consulta->bindParam(":email", $email);
                }

            // Asignar valores a los parámetros de limit y offset
            $consulta->bindValue(":empezar_desde", $empezar_desde, PDO::PARAM_INT);
            $consulta->bindValue(":num_registros", $num_registros, PDO::PARAM_INT);

            // Ejecutar la consulta
            $consulta->execute();
            $alumnos_registrados = $consulta->fetchAll(PDO::FETCH_OBJ);
            return $alumnos_registrados;

        }

    }


?>