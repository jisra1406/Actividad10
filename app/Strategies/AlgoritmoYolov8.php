<?php

namespace App\Strategies;

use App\Interfaces\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoYolov8 implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        return new ResultadoEstimacion(
            520.5,
            98.5,
            'YOLOv8'
        );
    }
}