<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Categorie;
use App\Entity\Membre;
use App\Entity\Commentaire;


use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use Faker;

class ArticleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create('fr_FR');

        
        // Créer des occurences des auteurs
        for ($k = 0; $k < 10; $k++) {
            $membre = new Membre();
            $membre->setNoms($faker->lastName())
                ->setPrenoms($faker->firstName())
                ->setFonction($faker->jobTitle())
                ->setDatEmploi($faker->dateTimeBetween('1990-01-01', '2012-12-31'));
            $manager->persist($membre);

             // Creer occurence de 10 Categories
            for ($i = 0; $i < 9; $i++) {
                $categorie = new Categorie();
                $categorie->setIntitule($faker->sentence(5))
                        ->setDescription($faker->sentence(10))
                          ->setImage($faker->image(null, 360, 360, 'animals', true));
                $manager->persist($categorie);



                for ($i = 0; $i < 10; $i++) {
                    $article = new Article();
                    $article->setTitre($faker->sentence(3));
                    $article->setCategorie($categorie);
                    $article->setDate($faker->dateTimeThisYear());
                    $article->setAuteur($membre);
                    $article->setPrix($faker->randomFloat(2, 10, 100));
                    $article->setResume($faker->text(200));
                   // $article->setCommentaire($faker->paragraph(3));

                    $manager->persist($article);

                    // Creons des commentaires pour les articles
                                for ($l = 1; $l <= mt_rand(4, 5); $l++) {
                                    $commentaire = new Commentaire();
                                    $date = (new \DateTime());
                                    //     $minimum = '-'.$days.'days';

                                    $commentaire->setAuteur($faker->name())
                                        ->setContenu($faker->realText($maxNbChars = 200, $indexSize = 2))
                                        ->setArticle($article)
                                        ->setDate($faker->dateTimeThisYear());
                                    $manager->persist($commentaire);
                                }
                }
            }

        }


        $manager->flush();
    }
}
