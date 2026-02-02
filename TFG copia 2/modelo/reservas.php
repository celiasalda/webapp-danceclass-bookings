<?php

class Reserva {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    //Función para obtener un listado de los alumnos que han reservado una clase
    public function obtenerListaAlumnosClase($id_clase){

         // Consulta SELECT para crear la tabla
        $sql = "SELECT alumnos.nombre, alumnos.email
             FROM reservas INNER JOIN alumnos ON reservas.email_alumno = alumnos.email
             WHERE id_clase = :id_clase";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindParam(":id_clase", $id_clase);

        // Ejecutar la consulta 
        $consulta->execute();
        $reservas = $consulta->fetchAll(PDO::FETCH_OBJ);
        return $reservas;
    }

    
    //Función para obtener todas las reservas realizadas por un usuario
    public function obtenerReservasAlumno($email_usuario, $empezar_desde, $num_registros) {

        $consulta_reservas= $this->conexion->prepare("SELECT clases.id_clase, clases.clase, clases.dia_hora, profesores.nombre AS nombre_profesor, reservas.id_reserva AS id_reserva
            FROM clases 
            INNER JOIN reservas ON reservas.id_clase = clases.id_clase 
            INNER JOIN profesores ON clases.profesor = profesores.email								
            WHERE reservas.email_alumno = :email AND clases.dia_hora>=CURRENT_TIMESTAMP
            LIMIT :empezar_desde , :num_registros");

        $consulta_reservas->bindParam(":email", $email_usuario);
        // Asignar valores a los parámetros de limit y offset
        $consulta_reservas->bindValue(":empezar_desde", (int)$empezar_desde, PDO::PARAM_INT);
        $consulta_reservas->bindValue(":num_registros", (int)$num_registros, PDO::PARAM_INT);

        $consulta_reservas->execute();
        $reservas_usuario = $consulta_reservas->fetchAll(PDO::FETCH_ASSOC);
        
        return $reservas_usuario;

    }

    public function reservarClase($idClase, $email_usuario) {

        try{
            //Se inicia una transacción para llevar a cabo varias peticiones a la vez
            $this->conexion->beginTransaction();

            //INSERT en la tabla reservas
            $consultaReserva = $this->conexion->prepare("INSERT INTO reservas (id_clase, email_alumno) VALUES (:idClase, :email)");
            $consultaReserva->bindParam(":idClase", $idClase);
            $consultaReserva->bindParam(":email", $email_usuario);
            $consultaReserva->execute();

             //UPDATE del bono del alumno
            $consultaBono = $this->conexion->prepare("UPDATE alumnos SET bono = bono - 1 WHERE email = :email");
            $consultaBono->bindParam(":email", $email_usuario);
            $consultaBono->execute();

            //UPDATE de la cuantía de reservas de la clase
            $consultaReservasClase = $this->conexion->prepare("UPDATE clases SET reservas = reservas + 1 WHERE id_clase = :idClase");
            $consultaReservasClase->bindParam(":idClase", $idClase);
            $consultaReservasClase->execute();

            //Confirmar la transacción
            $this->conexion->commit();

            return true; //Reserva exitosa

        } catch (PDOException $e) {
            $this->conexion->rollBack();
            throw $e;
        }
    }

    public function anularReserva ($id_reserva, $id_clase, $email_usuario){

        try{
            //Se inicia una transacción para llevar a cabo varias peticiones a la vez
            $this->conexion->beginTransaction();

            //DELETE en la tabla reservas
            $consultaReserva = $this->conexion->prepare("DELETE FROM reservas WHERE id_reserva = :id_reserva");
            $consultaReserva->bindParam(":id_reserva", $id_reserva);
            $consultaReserva->execute();

            //UPDATE del bono del alumno
            $consultaBono = $this->conexion->prepare("UPDATE alumnos SET bono = bono + 1 WHERE email = :email");
            $consultaBono->bindParam(":email", $email_usuario);
            $consultaBono->execute();

            //UPDATE de la cuantía de reservas de la clase
            $consultaReservasClase = $this->conexion->prepare("UPDATE clases SET reservas = reservas - 1 WHERE id_clase = :idClase");
            $consultaReservasClase->bindParam(":idClase", $id_clase);
            $consultaReservasClase->execute();

            //Confirmar transacción
            $this->conexion->commit();
            return true; //Anulación exitosa
            
        } catch (PDOException $e) {
            $this->conexion->rollBack();
            throw $e;
        }

    }
}
