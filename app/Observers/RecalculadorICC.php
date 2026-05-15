<?php 

namespace App\Observers;

use App\Interfaces\IRegistroPesoObserver;
use App\Models\RegistroPeso;

class RecalculadorICC implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        echo "ICC recalculado<br>";
    }
}