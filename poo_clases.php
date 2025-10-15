<?php
class AutoMovil{
    //Atributos
    public $anio;
    public $placa;
    public $color;
    public $marca;

    //Constructor
    public function __construct($a, $p, $c, $m){
        $this->anio = $a;
        $this->placa = $p;
        $this->color = $c;
        $this->marca = $m;
    }

    //Metodos
    public function encender(){
        echo "El auto $this->marca  ha sido encendido";
    }
    public function frenar(){
        echo "El auto $this->marca esta frenando";
    }
}

$wv = new AutoMovil(1970, "ABC123", "Mostaza", "Volkswagen");
$wv->encender();
$wv->placa = 'XYZ789';
echo($wv->placa);
?>