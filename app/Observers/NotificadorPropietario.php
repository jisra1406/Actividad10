<?php

namespace App\Observers;

use App\Interfaces\IRegistroPesoObserver;
use App\Models\RegistroPeso;

class NotificadorPropietario implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        echo "Email enviado al propietario<br>";
    }
} 