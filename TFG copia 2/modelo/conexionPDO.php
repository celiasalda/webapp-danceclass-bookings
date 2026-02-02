 <?php

    class BaseDatos {

        private $host = "localhost";
        private $dbname = "TFG_DAW";
        private $username = "root";
        private $contrasena = "";
        public $conexion; 

        public function CrearConexion() {

            $this->conexion = null;

            try{

                $this->conexion = new PDO ('mysql:host='. $this->host . ';dbname=' . $this->dbname, $this->username, $this->contrasena);
                //$bbdd = new PDO ('mysql:host=localhost; dbname=TFG_DAW', 'root', '');

                $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $this->conexion->exec("SET CHARACTER SET utf8");

                
                return $this->conexion;


            }catch(Exception $e){

                die('Error en la conexión: ' . $e->GetMessage());


            }finally{

                $this->conexion = null;
            }
        }

        public function FinConexion(){

                 $this->conexion = null;
            
            }

    }

 ?>
