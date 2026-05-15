<?php

namespace App\Factories;
use App\Interfaces\IRazaFactory;
use App\Models\Brahman;
use App\Models\Nelore;
use App\Models\Raza;

class RazaFactory implements IRazaFactory
{
    private array $razas = [
        'brahman' => Brahman::class,
        'nelore' => Nelore::class,
    ];

    public function create(string $nombreRaza): Raza
    {
        $nombreRaza = strtolower($nombreRaza);

        if (!isset($this->razas[$nombreRaza])) {
            throw new \Exception("Raza no soportada");
        }

        $clase = $this->razas[$nombreRaza];

        return new $clase();
    }
}