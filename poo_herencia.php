<?php

class Persona {
    public $nombre;
    public $email;

    public function __construct($nombre, $email) {
        $this->nombre = $nombre;
        $this->email = $email;
    }

    public function mostrar() {
        echo "Nombre: " . $this->nombre;
        echo "</br>";
        echo "Email: " . $this->email;
    }

    public function saludar() {
        echo "</br>";
        echo "Hola, mi nombre es " . $this->nombre;
    }
}

class Alumno extends Persona{
    private $nota;
    public function setNota($n){
        $this->nota = $n;
    }

    public function mostrar(){
        echo "Alumno </br>";
        parent::mostrar();
        echo "</br>";
        echo "Nota: " . $this->nota;
    }
}

class Profesor extends Persona{
    private $curso;

    public function setCurso($c){
        $this->curso = $c;
    }

    public function mostrar(){
        echo "Profesor </br>";
        parent::mostrar();
        echo "</br>";
        echo "Curso: " . $this->curso;
    }
}

$alumno1 = new Alumno("Juan Perez", "jperez@gmail.com");
$alumno1->setNota(18);
$alumno1->mostrar();
$alumno1->saludar();
echo "</br>";
$profesor1 = new Profesor("Ana Martinez", "amartinez@gmail.com");
$profesor1->setCurso("Matematicas");
$profesor1->mostrar();
$profesor1->saludar();
?>