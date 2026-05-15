<?php

namespace App\Observers;

use App\Interfaces\IRegistroPesoObserver;
use App\Models\RegistroPeso;

class AlertaSMS implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        echo "SMS enviado<br>";
    }
}