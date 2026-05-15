<?php
namespace App\Interfaces;
use App\Models\Raza;

interface IRazaFactory
{
    public function create(string $nombreRaza): Raza;
}