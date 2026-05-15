<?php

namespace App\Interfaces;

use App\ValueObjects\ResultadoEstimacion;

interface IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion;
} 