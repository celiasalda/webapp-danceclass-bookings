<?php

require_once "usuario.php";

class Profesor extends Usuario{

    private $nombre_tabla = "profesores";

    public function __construct($baseDatos){
        parent::__construct($baseDatos);
    }

    public function consultarDatosProfesor($email){
        $sql = "SELECT * FROM " . $this->nombre_tabla . " WHERE email = :email";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(":email", $email);
        $consulta->execute();
        $datos_profesor = $consulta->fetch(PDO::FETCH_ASSOC);
        return $datos_profesor;
    }

    public function obtenerNombreProfesor($email){
        $sql = "SELECT nombre FROM " . $this->nombre_tabla . " WHERE email = :email";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(":email",$email);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);

    }
}