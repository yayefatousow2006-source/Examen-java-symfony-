<?php

namespace App\Services;

use App\Dto\MaterielListDto;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(
        private readonly StockRepository $stockRepository,
    ) {}

    /**
     * @return MaterielListDto[]
     */
    public function listerStockEtClient(): array
    {
        $stocks = $this->stockRepository->findStockAndClient();
        $result = [];

        foreach ($stocks as $stock) {
            $client = $stock->getClient();

            $result[] = new MaterielListDto(
                reference: $stock->getReference(),
                clientNom: $client?->getNomComplet(),
                telephone: $client?->getTelephone(),
                typeMateriel: $stock->getTypeMateriel()?->value,
                quantite: $stock->getQuantite(),
                dateDebut: $stock->getDateDebut()?->format('d/m/Y'),
                dateFin: $stock->getDateFin()?->format('d/m/Y'),
                statut: $stock->getStatut()?->value,
            );
        }

        return $result;
    }
}
