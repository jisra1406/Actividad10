<?php

use Illuminate\Support\Facades\Route;

use App\Interfaces\IRazaFactory;

use App\Services\ReporteService;
use App\Services\EstimadorPesoService;

use App\Models\RegistroPeso;

use App\Observers\AlertaSMS;
use App\Observers\WebhookSenasa;
use App\Observers\RecalculadorICC;
use App\Observers\NotificadorPropietario;
use App\Observers\RegistroPesoSubject;

use App\Strategies\AlgoritmoYolov8;
use App\Strategies\AlgoritmoTablaReferencia;

Route::get('/', function () {

    return '
        <h1>Laboratorio Patrones de Diseño - BovWeight CR</h1>

        <ul>
            <li><a href="/prueba-factory">Factory Pattern</a></li>
            <li><a href="/prueba-repository">Repository Pattern</a></li>
            <li><a href="/prueba-observer">Observer Pattern</a></li>
            <li><a href="/prueba-strategy">Strategy Pattern</a></li>
        </ul>
    ';
});

Route::get('/prueba-factory', function (IRazaFactory $factory) {

    $raza = $factory->create('nelore');

    return $raza->getNombre();
});

Route::get('/prueba-repository', function (ReporteService $service) {

    $animales = $service->generarReporte(1);

    return response()->json($animales);
});

Route::get('/prueba-observer', function () {

    $subject = new RegistroPesoSubject();

    $subject->suscribir(new NotificadorPropietario());
    $subject->suscribir(new RecalculadorICC());
    $subject->suscribir(new WebhookSenasa());
    $subject->suscribir(new AlertaSMS());

    $registro = new RegistroPeso(1, 450.5);

    $subject->registrarPeso($registro);

    return "<br>Proceso completado";
});

Route::get('/prueba-strategy', function () {

    $datos = [
        'edad' => 24
    ];

    $algoritmo = new AlgoritmoYolov8();

    $conexionDisponible = false;

    if (!$conexionDisponible) {
        $algoritmo = new AlgoritmoTablaReferencia();
    }

    $service = new EstimadorPesoService($algoritmo);

    $resultado = $service->estimar($datos);

    return response()->json($resultado);
}); 