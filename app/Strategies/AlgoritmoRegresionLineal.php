<?php

namespace App\Strategies;

use App\Interfaces\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $peso = 300 + ($datosEntrada['edad'] * 2);

        return new ResultadoEstimacion(
            $peso,
            85.0,
            'Regresion Lineal'
        );
    }
} 