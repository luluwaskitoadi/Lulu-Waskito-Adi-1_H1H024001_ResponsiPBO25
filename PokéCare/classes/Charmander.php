<?php
declare(strict_types=1);
require_once __DIR__ . '/Pokemon.php';

class Charmander extends Pokemon {
    public function __construct(int $level = 5, int $hp = 39) {
        parent::__construct('Charmander', 'Fire', $level, $hp);
    }

    public function specialMove(): string {
        return "Ember: small fire attack that may burn the opponent.";
    }

    public function train(string $trainingType, int $intensity): array {
        if (strtolower($trainingType) === 'attack') {
            $intensity = (int)round($intensity * 1.2);
        }
        return parent::train($trainingType, $intensity);
    }
}
