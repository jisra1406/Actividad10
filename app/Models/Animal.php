<?php

namespace App\Models;

class Animal
{
    public int $id;
    public string $arete;
    public string $nombre;
    public int $ranchoId;

    public function __construct(
        int $id,
        string $arete,
        string $nombre,
        int $ranchoId
    ) {
        $this->id = $id;
        $this->arete = $arete;
        $this->nombre = $nombre;
        $this->ranchoId = $ranchoId;
    }
}