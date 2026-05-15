<?php 

namespace App\Interfaces;

use App\Models\RegistroPeso;

interface IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void;
}