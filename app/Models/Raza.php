<?php

namespace App\Models;

abstract class Raza
{
    protected string $nombre;

    public function getNombre(): string
    {
        return $this->nombre;
    }
}