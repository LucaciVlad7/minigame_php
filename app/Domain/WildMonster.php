<?php

namespace App\Domain;

class WildMonster extends Character{
    // Implementeaza metoda abstracta din Character
    protected static function getStatRanges(): array
    {
        return [
            // Valorile SPECIFICE pentru Hero
            'health'    => [50, 80],
            'strength'  => [55, 80],
            'defense'   => [50, 70],
            'speed'     => [40, 60],
            'luck'      => [30, 40],
        ];
    }

    public function attack(Character $opponent): void
    {
        if(! $opponent instanceof Kratos){
            throw new \InvalidArgumentException("Opponent must be an instance of Kratos.");
        }
        $opponent->enableMagicArmour();
        $damage =  $this->strength - $opponent->getDefense();
        if($damage<0){
            $damage = 0;
        }
        if($opponent->getMagicArmour()){
            $damage/=2;
        }
        $opponent->setHealth($opponent->getHealth() - $damage);
    }

    public function __toString(): string
    {
        $className = (new \ReflectionClass($this))->getShortName();

        return sprintf(
            "Wild Monster: [%s] Sănătate: %d, Forță: %d, Apărare: %d, Viteză: %d, Noroc: %.2f",
            $className,
            $this->health,
            $this->strength,
            $this->defense,
            $this->speed,
            $this->luck * 100
        );
    }
}
