<?php

namespace App\Repositories;

use App\Interfaces\IAnimalRepository;
use App\Models\Animal;

class EloquentAnimalRepository implements IAnimalRepository
{
    private array $animales = [];

    public function __construct()
    {
        $this->animales[] = new Animal(1, 'A001', 'Toro Max', 1);
        $this->animales[] = new Animal(2, 'A002', 'Luna', 1);
    }

    public function findByArete(string $arete): ?Animal
    {
        foreach ($this->animales as $animal) {
            if ($animal->arete === $arete) {
                return $animal;
            }
        }

        return null;
    }

    public function findAllByRancho(int $ranchoId): array
    {
        return array_filter(
            $this->animales,
            fn($animal) => $animal->ranchoId === $ranchoId
        );
    }

    public function save(Animal $animal): void
    {
        $this->animales[] = $animal;
    }

    public function delete(int $id): void
    {
        $this->animales = array_filter(
            $this->animales,
            fn($animal) => $animal->id !== $id
        );
    }
}