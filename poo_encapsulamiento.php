<?php
    class Usuario{
        //Atributos
        private $nombre;
        private $email;
        private $password;

        //Constructor
        public function __construct($n, $e, $p){
            $this->nombre = $n;
            $this->email = $e;
            $this->password = $p;
        }

        public function getNombre(){
            return $this->nombre;
        }

        public function setPassword($p){
            $this->password = $p;
        }

        public function motrarInfo(){
            echo "Nombre: $this->nombre <br>";
            echo "Email: $this->email <br>";
            echo "Password: $this->password <br>";
        }
    }

    $usuario1 = new Usuario("Juan Perez", "juan@gmail.com", "12345");
    $usuario1->motrarInfo();
    $usuario1->setPassword("67890");
    $usuario1->motrarInfo();

?>