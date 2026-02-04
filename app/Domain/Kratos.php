<?php

namespace App\Domain;

class Kratos extends Character{
    // Implementeaza metoda abstracta din Character
    private $rapidFire;
    private $magicArmour;
    public function __construct(){
        parent::__construct();
        $this->rapidFire = false;
        $this->magicArmour = false;
    }
    protected static function getStatRanges(): array
    {
        return [
            'health'    => [65, 100],
            'strength'  => [75, 90],
            'defense'   => [40, 50],
            'speed'     => [40, 50],
            'luck'      => [10, 20],
        ];
    }


    public function getRapidFire(): bool{
        return $this->rapidFire;
    }

    public function getMagicArmour(): bool{
        return $this->magicArmour;
    }

    public function enableRapidFire(): void{
        $chance=rand(1,100);
        if($chance<=15){
            $this->rapidFire = true;
        }
    }

    public function enableMagicArmour(): void{
        $chance=rand(1,100);
        if($chance<=15){
            $this->magicArmour = true;
        }
    }

    public function setRapidFire(bool $val): void{
        $this->rapidFire = $val;
    }

    public function setMagicArmour(bool $val): void{
        $this->magicArmour = $val;
    }

    // dupa o lovitura setam viata noua a eroului

    public function attack(Character $opponent): void
    {
        $damage =  $this->strength - $opponent->getDefense();
        if($damage<0){
            $damage = 0;
        }
        $this->enableRapidFire();
        if($this->rapidFire){
            $damage *= 2;
            $this->rapidFire = false;
        }
        $opponent->setHealth($opponent->getHealth() - $damage);
    }

    public function __toString(): string
    {
        $className = (new \ReflectionClass($this))->getShortName();

        return sprintf(
            "Kratos: [%s] Sănătate: %d, Forță: %d, Apărare: %d, Viteză: %d, Noroc: %.2f",
            $className,
            $this->health,
            $this->strength,
            $this->defense,
            $this->speed,
            $this->luck * 100
        );
    }
}
