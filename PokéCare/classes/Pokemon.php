<?php
declare(strict_types=1);

abstract class Pokemon {
    private string $name;
    private string $type;
    private int $level;
    private int $hp;

    public function __construct(string $name, string $type, int $level = 1, int $hp = 50) {
        $this->name = $name;
        $this->type = $type;
        $this->level = $level;
        $this->hp = $hp;
    }

    public function getName(): string { return $this->name; }
    public function getType(): string { return $this->type; }
    public function getLevel(): int { return $this->level; }
    public function getHp(): int { return $this->hp; }

    protected function setLevel(int $level): void { $this->level = $level; }
    protected function setHp(int $hp): void { $this->hp = max(0, $hp); }

    abstract public function specialMove(): string;

    public function train(string $trainingType, int $intensity): array {
        $before = ['level' => $this->level, 'hp' => $this->hp];

        switch (strtolower($trainingType)) {
            case 'attack':
                $levelGain = (int)floor($intensity / 10) + 1;
                $hpGain    = (int)floor($intensity / 5);
                break;
            case 'defense':
                $levelGain = (int)floor($intensity / 12) + 1;
                $hpGain    = (int)floor($intensity / 4);
                break;
            case 'speed':
                $levelGain = (int)floor($intensity / 15) + 1;
                $hpGain    = (int)floor($intensity / 6);
                break;
            default:
                $levelGain = (int)floor($intensity / 20);
                $hpGain    = (int)floor($intensity / 10);
        }

        $this->setLevel($this->level + $levelGain);
        $this->setHp($this->hp + $hpGain);

        $after = ['level' => $this->level, 'hp' => $this->hp];

        return [
            'before'    => $before,
            'after'     => $after,
            'levelGain' => $levelGain,
            'hpGain'    => $hpGain,
            'special'   => $this->specialMove(),
            'time'      => date('Y-m-d H:i:s'),
            'type'      => $trainingType,
            'intensity' => $intensity
        ];
    }
}
