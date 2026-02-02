<?php

class Clase {

    private $conexion;
    private $nombre_tabla = "clases";

    public function __construct($baseDatos){
        $this->conexion = $baseDatos;
    }

    //Función CREAR CLASE
    public function crearClase($nombre, $dia_hora, $profesor, $aforo) {
        $sql = "INSERT INTO " . $this->nombre_tabla . " (clase, dia_hora, profesor, aforo) VALUES (:clase, :dia_hora, :profesor, :aforo)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(":clase", $nombre);
        $consulta->bindParam(":dia_hora", $dia_hora);
        $consulta->bindParam(":profesor", $profesor);
        $consulta->bindParam(":aforo", $aforo);
        return $consulta->execute();
    }

    //Función ELIMINAR CLASE
    public function eliminarClase($id_clase) {
        $sql = "DELETE FROM " . $this->nombre_tabla . " WHERE id_clase = :id_clase";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(":id_clase", $id_clase);
        return $consulta->execute();
    }

    //Función EDITAR CLASE
    public function editarClase($id_clase, $nombre, $dia_hora, $profesor, $aforo){
        $sql = "UPDATE " . $this->nombre_tabla . " SET clase = :nombre, dia_hora = :dia_hora, profesor = :profesor, aforo = :aforo WHERE id_clase = :id_clase";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(":nombre", $nombre);
        $consulta->bindParam(":dia_hora", $dia_hora);
        $consulta->bindParam(":profesor", $profesor);
        $consulta->bindParam(":aforo", $aforo);
        $consulta->bindParam(":id_clase", $id_clase);
        return $consulta->execute();
    }
    //Función CONSULTAR CLASES
    public function consultarClases($fecha, $profesor, $empezar_desde, $num_registros){

        // Construir la parte de la consulta SQL para los filtros
        $where = "WHERE 1=1";
            if (!empty($fecha)) {
                    $where .= " AND c.dia_hora BETWEEN :fecha_inicio AND :fecha_fin";
                }
                if (!empty($profesor)) {
                    $where .= " AND c.profesor = :profesor";
                }
        
        //Consulta
        $sql = "SELECT c.*, p.nombre 
                FROM " . $this->nombre_tabla . " c
                INNER JOIN profesores p ON c.profesor = p.email 
                $where AND c.dia_hora>=CURRENT_TIMESTAMP
                ORDER BY c.dia_hora ASC
                LIMIT :empezar_desde , :num_registros";

  
        //Preparamos la consulta
        $consulta = $this->conexion->prepare($sql);

        // Asignar valores a los parámetros de limit y offset
        $consulta->bindParam(":empezar_desde", $empezar_desde, PDO::PARAM_INT);
        $consulta->bindParam(":num_registros", $num_registros, PDO::PARAM_INT);

        //Asignar valores a los filtros de búsqueda
        if (!empty($fecha)) {
            $fecha_inicio = $fecha . " 00:00:00";
            $fecha_fin = $fecha . " 23:59:59";
            $consulta->bindParam(":fecha_inicio", $fecha_inicio);
            $consulta->bindParam(":fecha_fin", $fecha_fin);
        }
        if (!empty($profesor)) {
            $consulta->bindParam(":profesor", $profesor);
        }

        //Ejecutar consulta
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
        
    }
}