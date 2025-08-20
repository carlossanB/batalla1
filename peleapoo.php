<?php
echo "Batalla de heroes".PHP_EOL;
class Personajes {
 public $nombre;
    public $vida;
    public $dañoMinimo;
    public $dañoMaximo;
    public $evasion;
    public $regenerando = false;

    public function __construct($nombre, $vida, $dañoMinimo, $dañoMaximo ,$evasion, $regenerando)
      {
         $this->nombre= $nombre;
        $this->vida=$vida;
        $this->dañoMinimo= $dañoMinimo;
        $this->dañoMaximo= $dañoMaximo;
        $this-> evacion= $evasion;
        $this->regenerando= $regenerando;
        
      }
         function saludar(){
        echo "la gran batalla de Deadpool y Wolverine inicia".PHP_EOL;
       
    }

      public function atacar($oponente) {
        
        
        
        if (rand(1,100) <= $oponente->evasion) {
            echo "{$oponente->nombre} esquivó el ataque de {$this->nombre}!".PHP_EOL;
            
        }

        
        $daño = rand($this->dañoMinimo, $this->dañoMaximo);
        $oponente->vida -= $daño;
         sleep(2);
        echo "{$this->nombre} ataca a {$oponente->nombre} con {$daño} de daño.".PHP_EOL;

        
        if ($daño == $this->dañoMaximo) {
            echo "bastante daño {$oponente->nombre} debe regenerarse y perdera su siguiente turno.".PHP_EOL;
            $oponente->regenerando = true;
        }
        if ($oponente->vida < 0) $oponente->vida = 0;
        echo "Vida de {$oponente->nombre}: {$oponente->vida}".PHP_EOL;
    }
    public function estaconvida(){
    return $this->vida > 0;
    
    }
   
}
   
       
$deadpool = new Personajes("deadpool" ,readline(" ingrese la vida de Deadpool "),1,40,25,false );
$Wolverine = new Personajes("Wolverine" ,readline(" ingrese la vida de Wolverine "),1,60,20,false );
$deadpool -> saludar();

$turno=1;

while($deadpool->estaconvida() && $Wolverine -> estaconvida () )
    $deadpool ->atacar ($Wolverine);
   $Wolverine ->atacar ($deadpool);

   
   $turno++;
