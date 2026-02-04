<?php

namespace App\Domain;

use Illuminate\Support\Str;
abstract class Character{
    protected $health;
    protected $strength;
    protected $defense;
    protected $speed;
    protected $luck;
    protected $isAlive;

//    se va schimba in clasele care mostenesc Character
    protected const STAT_RANGES = [
        'health' => [0,100],
        'strength' => [0,100],
        'defense' => [0,100],
        'speed' => [0,100],
        'luck' => [0,100],
    ];

    // Metodă abstractă: FIECARE clasă copil TREBUIE să implementeze această metodă
    // și să returneze array-ul STAT_RANGES.
    abstract protected static function getStatRanges(): array;
    abstract protected function attack(Character $opponent): void;
    public function __construct()
    {
        // Atributul name nu este inclus, conform cerinței anterioare
        $this->health   = $this->generateStat('health');
        $this->strength = $this->generateStat('strength');
        $this->defense  = $this->generateStat('defense');
        $this->speed    = $this->generateStat('speed');
        $this->luck     = $this->generateStat('luck') / 100.0;
        $this->isAlive =true;
    }

    /**
     * Generează o valoare aleatorie utilizând getStatRanges() definit în clasa copil.
     */
    protected function generateStat(string $statName): int
    {
        // Aici folosim static::getStatRanges() pentru a apela metoda din clasa copil (Hero/Enemy)
        $ranges = static::getStatRanges();

        if (!isset($ranges[$statName])) {
            throw new \InvalidArgumentException("Statistica '{$statName}' nu este definită în clasa copil.");
        }

        $min = $ranges[$statName][0];
        $max = $ranges[$statName][1];

        return rand($min, $max);
    }
    public function getStrength(): int{return $this->strength;}
    public function getSpeed(): int{return $this->speed;}
    public function getLuck(): float{return $this->luck;}
    public function getHealth(): int{
        return $this->health;
    }
    public function getDefense(): int{
        return $this->defense;
    }
    public function setStrength(int $newStrength): void
    {
        $this->strength = $newStrength;
    }

    public function setDefense(int $newDefense): void
    {
        $this->defense = $newDefense;
    }

    public function setSpeed(int $newSpeed): void
    {
        $this->speed = $newSpeed;
    }

    public function setLuck(float $newLuck): void
    {
        // Luck este stocată ca float, nu ca int/100
        $this->luck = $newLuck;
    }
    public function setHealth(int $newHealth): void
    {
        $maxHealth = static::getStatRanges()['health'][1];
        $this->health = min($newHealth, $maxHealth);
    }
}
