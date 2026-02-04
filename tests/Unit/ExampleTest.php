<?php

namespace Tests\Unit;

use App\Domain\Kratos;
use App\Domain\WildMonster;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{

    public function kratos_atributes()
    {
        $kratos = new Kratos();
        $health = $kratos->getHealth();
        $this->assertGreaterThanOrEqual(65, $health, "Health sub limita inferioară (65).");
        $this->assertLessThanOrEqual(100, $health, "Health peste limita superioară (100).");

        // 2. Strength (Forță): Interval [75, 90]
        $strength = $kratos->getStrength();
        $this->assertGreaterThanOrEqual(75, $strength, "Strength sub limita inferioară (75).");
        $this->assertLessThanOrEqual(90, $strength, "Strength peste limita superioară (90).");

        // 3. Defence (Apărare): Interval [40, 50]
        $defense = $kratos->getDefense();
        $this->assertGreaterThanOrEqual(40, $defense, "Defense sub limita inferioară (40).");
        $this->assertLessThanOrEqual(50, $defense, "Defense peste limita superioară (50).");

        // 4. Speed (Viteză): Interval [40, 50]
        $speed = $kratos->getSpeed();
        $this->assertGreaterThanOrEqual(40, $speed, "Speed sub limita inferioară (40).");
        $this->assertLessThanOrEqual(50, $speed, "Speed peste limita superioară (50).");

        // 5. Luck (Noroc): Interval [0.10, 0.20] (deoarece este / 100.0)
        $luck = $kratos->getLuck();
        $this->assertGreaterThanOrEqual(0.10, $luck, "Luck sub limita inferioară (0.10).");
        $this->assertLessThanOrEqual(0.20, $luck, "Luck peste limita superioară (0.20).");
    }

    /** @test */
    public function kratos_can_set_and_limit_health()
    {
        $kratos = new Kratos();

        // 1. Setează sănătatea la o valoare validă
        $kratos->setHealth(85);
        $this->assertEquals(85, $kratos->getHealth(), "setHealth nu a setat corect valoarea.");

        // 2. Setează sănătatea la o valoare care depășește maximul (100)
        $kratos->setHealth(150);
        $this->assertEquals(100, $kratos->getHealth(), "setHealth nu a limitat valoarea maximă la 100.");

        // 3. Setează sănătatea la o valoare foarte mică (pentru a verifica limitele minime)
        $kratos->setHealth(1);
        $this->assertEquals(1, $kratos->getHealth(), "setHealth a eșuat la setarea valorii minime.");
    }



    /** @test */
    public function wild_monster_stats_are_within_defined_ranges()
    {
        // ARRANGE (Aranjează) & ACT (Acționează)
        $monster = new WildMonster();

        // ASSERT (Asertă) - Verifică fiecare atribut pe baza intervalelor

        // 1. Health (Sănătate): Interval [50, 80]
        $health = $monster->getHealth();
        $this->assertGreaterThanOrEqual(50, $health, "Health sub limita inferioară (50).");
        $this->assertLessThanOrEqual(80, $health, "Health peste limita superioară (80).");

        // 2. Strength (Forță): Interval [55, 80]
        $strength = $monster->getStrength();
        $this->assertGreaterThanOrEqual(55, $strength, "Strength sub limita inferioară (55).");
        $this->assertLessThanOrEqual(80, $strength, "Strength peste limita superioară (80).");

        // 3. Defence (Apărare): Interval [50, 70]
        $defense = $monster->getDefense();
        $this->assertGreaterThanOrEqual(50, $defense, "Defense sub limita inferioară (50).");
        $this->assertLessThanOrEqual(70, $defense, "Defense peste limita superioară (70).");

        // 4. Speed (Viteză): Interval [40, 60]
        $speed = $monster->getSpeed();
        $this->assertGreaterThanOrEqual(40, $speed, "Speed sub limita inferioară (40).");
        $this->assertLessThanOrEqual(60, $speed, "Speed peste limita superioară (60).");

        // 5. Luck (Noroc): Interval [0.30, 0.40] (deoarece este / 100.0)
        $luck = $monster->getLuck();
        $this->assertGreaterThanOrEqual(0.30, $luck, "Luck sub limita inferioară (0.30).");
        $this->assertLessThanOrEqual(0.40, $luck, "Luck peste limita superioară (0.40).");
    }

    /** @test */
    public function test_basic_attack_damage_calculation()
    {
        $attacker = new Kratos();
        $defender = new WildMonster();

        // Setează valori cunoscute pentru calcul deterministic
        $attacker->setStrength(80); // Kratos
        $defender->setDefense(50);  // Monster
        $initialHealth = $defender->getHealth();

        $attacker->attack($defender);

        $expectedDamage = 80 - 50; // 30
        $this->assertEquals($initialHealth - $expectedDamage, $defender->getHealth(),
            "Atacul de bază nu a aplicat daunele corecte.");
    }

    /** @test */
    public function test_attack_damage_is_zero_if_defense_is_higher()
    {
        $attacker = new Kratos();
        $defender = new WildMonster();

        // Forță mai mică decât Apărare
        $attacker->setStrength(40);
        $defender->setDefense(60);
        $initialHealth = $defender->getHealth();

        $attacker->attack($defender);

        $this->assertEquals($initialHealth, $defender->getHealth(),
            "Daunele ar trebui să fie 0 când Apărarea > Forța.");
    }

    /** @test */
    public function test_kratos_rapid_fire_doubles_damage_and_resets()
    {
        $kratos = new Kratos();
        $monster = new WildMonster();

        // Setează valori cunoscute
        $kratos->setStrength(80);
        $monster->setDefense(50);
        $kratos->setRapidFire(true); // Activează Rapid Fire
        $initialHealth = $monster->getHealth();

        // Daune de bază: 30. Daune așteptate (duble): 60.
        $kratos->attack($monster);

        $expectedDamage = (80 - 50) * 2;

        $this->assertEquals($initialHealth - $expectedDamage, $monster->getHealth(),
            "Rapid Fire nu a dublat daunele.");
        $this->assertFalse($kratos->getRapidFire(),
            "Rapid Fire nu a fost resetat după atac.");
    }

    /** @test */
    public function test_monster_attack_is_halved_by_magic_armour()
    {
        $monster = new WildMonster();
        $kratos = new Kratos();

        // Setează valori cunoscute și activează armura
        $monster->setStrength(80); // Monster
        $kratos->setDefense(40);   // Kratos
        $kratos->setMagicArmour(true);
        $initialHealth = $kratos->getHealth();

        // Daune de bază: 80 - 40 = 40. Daune așteptate (înjumătățite): 20.
        $monster->attack($kratos);

        $expectedDamage = (80 - 40) / 2;

        $this->assertEquals($initialHealth - $expectedDamage, $kratos->getHealth(),
            "Magic Armour nu a înjumătățit daunele.");
        }
}
