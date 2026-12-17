<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ReservationFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $chaise = new Materiel();
        $chaise->setNom('Chaise');

        $bache = new Materiel();
        $bache->setNom('Bâche');

        $sono = new Materiel();
        $sono->setNom('Sono');

        $manager->persist($chaise);
        $manager->persist($bache);
        $manager->persist($sono);

        $donnees = [
            ['SB-001', 'Awa Ndiaye', '771112233', $chaise, 150, '09/01/2027', '10/01/2027', 'en_attente'],
            ['SB-002', 'Modou Fall', '762223344', $bache, 2, '15/01/2027', '18/01/2027', 'en_attente'],
            ['SB-003', 'Fatou Sarr', '783334455', $sono, 1, '01/02/2027', '01/02/2027', 'confirmee'],
            ['SB-004', 'Cheikh Ba', '704445566', $chaise, 80, '10/02/2027', '10/02/2027', 'confirmee'],
            ['SB-005', 'Khady Gueye', '775556677', $chaise, 40, '01/03/2027', '04/03/2027', 'rendue'],
        ];

        foreach ($donnees as [$reference, $nom, $telephone, $materiel, $quantite, $debut, $fin, $statut]) {
            $client = new Client();
            $client->setNom($nom);
            $client->setTelephone($telephone);

            $reservation = new Reservation();
            $reservation->setReference($reference);
            $reservation->setDateDebutAt(new \DateTimeImmutable($debut));
            $reservation->setDateFinAt(new \DateTimeImmutable($fin));
            $reservation->setQuantite($quantite);
            $reservation->setStatut($statut);
            $reservation->setClient($client);
            $reservation->setMateriel($materiel);

            $manager->persist($client);
            $manager->persist($reservation);
        }

        $manager->flush();
    }
}