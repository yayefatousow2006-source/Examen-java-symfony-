<?php

namespace App\Dto;

class MaterielListDto
{
    public function __construct(
        public readonly ?string $reference = null,
        public readonly ?string $clientNom = null,
        public readonly ?string $telephone = null,
        public readonly ?string $typeMateriel = null,
        public readonly ?int $quantite = null,
        public readonly ?string $dateDebut = null,
        public readonly ?string $dateFin = null,
        public readonly ?string $statut = null,
    ) {}
}
