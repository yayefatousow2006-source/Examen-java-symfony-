<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Reservation;
use App\Services\ReferenceService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly ReferenceService $referenceService = new ReferenceService(),
    ) {}

    public function load(ObjectManager $manager): void
    {
        $rows = [
            ['Awa Ndiaye', '771112233', 'Chaise', 150, '2027-01-09', '2027-01-10', 'en_attente'],
            ['Modou Fall', '762223344', 'Bâche', 2, '2027-01-15', '2027-01-18', 'en_attente'],
            ['Fatou Sarr', '783334455', 'Sono', 1, '2027-02-01', '2027-02-01', 'confirmee'],
            ['Cheikh Ba', '704445566', 'Chaise', 80, '2027-01-10', '2027-01-14', 'confirmee'],
            ['Khady Gueye', '775556677', 'Chaise', 40, '2027-03-01', '2027-03-04', 'rendue'],
        ];

        $clients = [];

        foreach ($rows as $index => [$nom, $tel, $materiel, $qte, $du, $au, $statut]) {
            if (!isset($clients[$nom])) {
                $client = new Client();
                $client->setNomComplet($nom);
                $client->setTelephone($tel);
                $manager->persist($client);
                $clients[$nom] = $client;
            }

            $reservation = new Reservation();
            $reservation->setReference($this->referenceService->generate($index + 1));
            $reservation->setClient($clients[$nom]);
            $reservation->setMateriel($materiel);
            $reservation->setQuantite($qte);
            $reservation->setDateDebut(new \DateTimeImmutable($du));
            $reservation->setDateFin(new \DateTimeImmutable($au));
            $reservation->setStatut($statut);

            $manager->persist($reservation);
        }

        $manager->flush();
    }
}
