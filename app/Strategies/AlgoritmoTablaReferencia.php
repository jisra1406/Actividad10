<?php

namespace App\Strategies;

use App\Interfaces\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        return new ResultadoEstimacion(
            450,
            70,
            'Tabla Referencia'
        );
    }
} 