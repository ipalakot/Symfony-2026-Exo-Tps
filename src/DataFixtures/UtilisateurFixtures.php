<?php

namespace App\DataFixtures;

use App\Entity\Utilisateur;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use Faker;

class UtilisateurFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
    // Initialiser les données de l'entité Utilisateur
     $faker = Faker\Factory::create('fr_FR');
        //
            for ($i = 0; $i< 50; $i++) {
            $utilisateur = new Utilisateur();
            $utilisateur->setNoms($faker->lastName());
            $utilisateur->setPrenoms($faker->firstName());
            $utilisateur->setAdresse($faker->address());
            $utilisateur->setDatenaissance($faker->dateTimeBetween('now', '+80 years'));
            $utilisateur->setGenre($faker->randomElement(['Homme', 'Femme', 'Autre']));
            $utilisateur->setTelephone($faker->mobileNumber());
            $utilisateur->setMail($faker->email());
            $utilisateur->setLogin($faker->userName()); 

        // Preparer l'enregistrement dans la BDD
            $manager->persist($utilisateur);
            }

    // Enregistrer dans BDD
        $manager->flush();
    }
}