<?php 

namespace App\Services;

use App\Interfaces\IAnimalRepository;

class ReporteService
{
    private IAnimalRepository $repository;

    public function __construct(IAnimalRepository $repository)
    {
        $this->repository = $repository;
    }

    public function generarReporte(int $ranchoId): array
    {
        return $this->repository->findAllByRancho($ranchoId);
    }
}