<?php

class Personaje {

    public $nombre;
    public $vida;
    public $dañoMin;
    public $dañoMax;
    public $evacion;
    public $pierdeTurno;

    public function __construct($nombre, $vida, $dañoMin, $dañoMax, $evacion) {

        $this->nombre = $nombre;
        $this->vida = $vida;
        $this->dañoMin = $dañoMin;
        $this->dañoMax = $dañoMax;
        $this->evacion = $evacion;      

    }

    public function atacar($oponente){

        if ($this->pierdeTurno < 0){
            echo "{$this->nombre} Pierde este turno, se esta regenerando.\n";
            return;
        }
        $daño = rand($this->dañoMin, $this->dañoMax);
        echo "{$this->nombre} le da un puñetazo a {$oponente->nombre} y le causa {$daño} de daño.\n";
        $oponente->vida -= $daño;
    }
    public function evadir($oponente){
        if (rand(1,25) <= $oponente->evacion) {
}

    $daño = rand($this->dañoMin, $this->dañoMax);
    $oponente->vida -= $daño;

    if ($daño == $this->dañoMax) {
            $oponente->turnosPerdidos = 1;
            echo "{$this->nombre} realizo un daño maximo de ($daño). {$oponente->nombre} perderá un turno.\n";
        } else {
            echo "{$this->nombre} le hizo $daño de daño a {$oponente->nombre}.\n";
        }
}

}

    $vidaD = (int)readline("Cual es la vida de Deadpool: ");
    $vidaW = (int)readline("Cual es la vida de Wolverine: ");

    $deadpool = new personaje ("Deadpool",$vidaD, 10, 100, 25);
    $wolverine = new personaje("Wolverine", $vidaW, 10, 120, 20);

    $turno = 1;

    while ($deadpool->vida > 0 && $wolverine->vida > 0) {
        
        echo "\nTurno $turno\n";

    $deadpool->atacar($wolverine);
    echo "Vida de Deadpool: {$deadpool->vida} -- Vida de Wolverine: {$wolverine->vida}\n";
    if ($wolverine->vida <= 0) 
        
    break;

    $wolverine->atacar($deadpool);
    echo "Vida de Deadpool: {$deadpool->vida} -- Vida de Wolverine: {$wolverine->vida}\n";

    $turno ++;
    sleep (1);

}

    echo "\n¡¡¡¡RESULTADO DE LA BATALLA!!!!!\n";
    if ($deadpool->vida <= 0) {
    echo "Wolverine ganó la batalla!!!!\n";
    } else {
    echo "Deadpool ganó la batalla!!!!\n";
}


