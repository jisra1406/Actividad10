<?php 

namespace App\Observers;

use App\Interfaces\IRegistroPesoObserver;
use App\Models\RegistroPeso;

class WebhookSenasa implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        echo "Webhook enviado a SENASA<br>";
    }
}