<?php

// parte anteriore: attacco
// lanciarazzi
// mitra
// bomba

// parte posteriore: difesa e movimento
// corazza
// rampino
// turbo

// parte anteriore
abstract class Front
{
    abstract public function attack($damage);
}

class Rocket extends Front
{
    public function attack($damage)
    {
        echo "Attivazione missili! BOOOM! Danni inflitti: $damage \n";
    }
}

class Gun extends Front
{
    public function attack($damage)
    {
        echo "Colpi a ripetizione!!! Danni inflitti: $damage \n";
    }
}

class Bomb extends Front
{
    public function attack($damage)
    {
        echo "Bomba lanciata! Danni inflitti: $damage \n";
    }
}

// parte posteriore
abstract class Back
{
    abstract public function defence();
}

class Shield extends Back
{
    public function defence()
    {
        echo "Corazza impenetrabile attivata! \n";
    }
}

class Grab extends Back
{
    public function defence()
    {
        echo "Bersaglio agganciato! \n";
    }
}

class Turbo extends Back
{
    public function defence()
    {
        echo "Super velocità attivata! \n";
    }
}

// creiamo la batmobile
class Batmobile
{
    public $attacco;
    public $difesa;

    public function __construct(Front $new_attacco, Back $new_difesa)
    {
        $this->attacco = $new_attacco;
        $this->difesa = $new_difesa;
    }
}

$batmobile1 = new Batmobile(new Rocket, new Shield);
$batmobile2 = new Batmobile(new Gun, new Grab);
$batmobile3 = new Batmobile(new Bomb, new Turbo);

$batmobile1->attacco->attack(15);
