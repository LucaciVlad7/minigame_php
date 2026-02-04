<?php

namespace App\Service;

use App\Domain\Character;

class Battle{
    private $hero;
    private $enemy;
    private $currentRound;

    public function __construct($hero, $enemy){
        $this->hero = $hero;
        $this->enemy = $enemy;
        $this->currentRound = 1;
    }

    private function determineInitialAttacker(): Character
    {
        $heroSpeed = $this->hero->getSpeed();
        $enemySpeed = $this->enemy->getSpeed();

        $heroLuck = $this->hero->getLuck();
        $enemyLuck = $this->enemy->getLuck();

        // 1. Compară Viteza
        if ($heroSpeed > $enemySpeed) {
            return $this->hero;
        }

        if ($enemySpeed > $heroSpeed) {
            return $this->enemy;
        }

        // 2. Viteza este egală: Compară Norocul
        // Folosim >= pentru a da prioritate Hero-ului în caz de egalitate perfectă
        if ($heroLuck >= $enemyLuck) {
            return $this->hero;
        }

        // Dacă nici Hero, nici Enemy nu au câștigat la viteză sau noroc, Enemy începe
        return $this->enemy;
    }

    public function startBattle(): array
    {

        $initialHeroStats = [
            'health' => $this->hero->getHealth(),
            'strength' => $this->hero->getStrength(),
            'defense' => $this->hero->getDefense(),
            'speed' => $this->hero->getSpeed(),
            'luck' => (int)($this->hero->getLuck() * 100),
        ];

        $initialEnemyStats = [
            'health' => $this->enemy->getHealth(),
            'strength' => $this->enemy->getStrength(),
            'defense' => $this->enemy->getDefense(),
            'speed' => $this->enemy->getSpeed(),
            'luck' => (int)($this->enemy->getLuck() * 100),
        ];
        // 1. Începe capturarea output-ului (în loc de echo direct)
        ob_start();

        $attacker = $this->determineInitialAttacker();
        // Defender-ul este celălalt personaj
        $defender = ($attacker === $this->hero) ? $this->enemy : $this->hero;

        echo "Lupta începe! Atacator inițial: " . class_basename($attacker) . "\n";
        echo "Apărător inițial: " . class_basename($defender) . "\n\n";

        // NOTĂ: Dacă doriți să trimiteți statisticile INIȚIALE către frontend,
        // trebuie să le salvăm aici înainte ca runda 1 să înceapă și să le returnăm în array-ul final.
        // Pentru moment, folosim getHealth/getStrength, etc. care returnează valorile curente.

        while($this->currentRound <= 15){
            echo "--- Runda {$this->currentRound} ---\n";

            // 1. Atacatorul atacă
            echo "Acum atacă: " . class_basename($attacker) . "\n";
            $attacker->attack($defender);
            echo "Stare " . class_basename($defender) . " după atac: Sănătate rămasă: " . $defender->getHealth() . "\n";

            if($defender->getHealth() <= 0){
                echo "\n*** LUPTA S-A ÎNCHEIAT! ***\n";
                echo "Câștigător: " . class_basename($attacker) . "\n";
                // 2. Încheie capturarea și pregătește rezultatele
                $textLog = ob_get_clean();
                return $this->formatResults($textLog, $this->hero, $this->enemy, $initialHeroStats, $initialEnemyStats);
            }

            // 2. Apărătorul contraatacă
            echo "Acum atacă: " . class_basename($defender) . "\n";
            $defender->attack($attacker);
            echo "Stare " . class_basename($attacker) . " după atac: Sănătate rămasă: " . $attacker->getHealth() . "\n";

            if($attacker->getHealth() <= 0){
                echo "\n*** LUPTA S-A ÎNCHEIAT! ***\n";
                echo "Câștigător: " . class_basename($defender) . "\n";
                // 2. Încheie capturarea și pregătește rezultatele
                $textLog = ob_get_clean();
                return $this->formatResults($textLog, $this->hero, $this->enemy, $initialHeroStats, $initialEnemyStats);
            }

            $this->currentRound++;
            echo "\n";
        }

        // Logica pentru depășirea limitei de 15 runde
        if($this->currentRound > 15){
            echo "\n*** LUPTA S-A ÎNCHEIAT! (Limita de 15 runde atinsă) ***\n";

            $heroHealth = $this->hero->getHealth();
            $enemyHealth = $this->enemy->getHealth();

            if ($heroHealth > $enemyHealth) {
                echo "Câștigător: " . get_class($this->hero) . " (Sănătate: {$heroHealth})\n";
            } elseif ($enemyHealth > $heroHealth) {
                echo "Câștigător: " . get_class($this->enemy) . " (Sănătate: {$enemyHealth})\n";
            } else {
                echo "Egalitate! Ambele personaje au la fel de multa viata: {$heroHealth}\n";
            }
        }

        // 2. Încheie capturarea și pregătește rezultatele (pentru cazurile de timeout/egalitate)
        $textLog = ob_get_clean();
        return $this->formatResults($textLog, $this->hero, $this->enemy, $initialHeroStats, $initialEnemyStats);
    }

    /**
     * Formatează rezultatele pentru a fi trimise ca răspuns JSON.
     */
    private function formatResults(
        string $textLog,
        Character $hero,
        Character $enemy,
        array $initialHeroStats,
        array $initialEnemyStats
    ): array
    {
        $logLines = array_filter(explode("\n", $textLog));

        $winnerMessage = "No winner determined.";
        $isHeroWinner = false;

        foreach (array_reverse($logLines) as $line) {
            if (str_contains($line, 'Câștigător: ')) {
                $winnerMessage = $line;
                $isHeroWinner = str_contains($line, 'Kratos');
                break;
            }
        }

        return [
            'initial_hero_stats' => $initialHeroStats,  // Statisticile INIȚIALE salvate
            'final_hero_stats' => [  // Statisticile FINALE după luptă
                'health' => $hero->getHealth(),
                'strength' => $hero->getStrength(),
                'defense' => $hero->getDefense(),
                'speed' => $hero->getSpeed(),
                'luck' => (int)($hero->getLuck() * 100),
            ],
            'initial_enemy_stats' => $initialEnemyStats,  // Statisticile INIȚIALE salvate
            'final_enemy_stats' => [  // Statisticile FINALE după luptă
                'health' => $enemy->getHealth(),
                'strength' => $enemy->getStrength(),
                'defense' => $enemy->getDefense(),
                'speed' => $enemy->getSpeed(),
                'luck' => (int)($enemy->getLuck() * 100),
            ],
            'log' => $logLines,
            'winner' => [
                'message' => $winnerMessage,
                'is_hero' => $isHeroWinner
            ]
        ];
    }
}
