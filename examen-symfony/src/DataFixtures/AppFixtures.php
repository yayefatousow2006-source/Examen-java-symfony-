<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Reservation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $rows = [
            ['SB-001', 'Awa Ndiaye', '771112233', 'Chaise', 150, '2027-01-09', '2027-01-10', 'en_attente'],
            ['SB-002', 'Modou Fall', '762223344', 'Bâche', 2, '2027-01-15', '2027-01-18', 'en_attente'],
            ['SB-003', 'Fatou Sarr', '783334455', 'Sono', 1, '2027-02-01', '2027-02-01', 'confirmee'],
            ['SB-004', 'Cheikh Ba', '704445566', 'Chaise', 80, '2027-01-10', '2027-01-14', 'confirmee'],
            ['SB-005', 'Khady Gueye', '775556677', 'Chaise', 40, '2027-03-01', '2027-03-04', 'rendue'],
        ];

        $clients = [];

        foreach ($rows as [$ref, $nom, $tel, $materiel, $qte, $du, $au, $statut]) {
            if (!isset($clients[$nom])) {
                $client = new Client();
                $client->setNomComplet($nom);
                $client->setTelephone($tel);
                $manager->persist($client);
                $clients[$nom] = $client;
            }

            $reservation = new Reservation();
            $reservation->setReference($ref);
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