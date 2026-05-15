<?php 

namespace App\Models;

class RegistroPeso
{
    public int $animalId;
    public float $peso;

    public function __construct(int $animalId, float $peso)
    {
        $this->animalId = $animalId;
        $this->peso = $peso;
    }
}