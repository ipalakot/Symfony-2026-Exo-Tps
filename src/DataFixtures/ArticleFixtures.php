<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use App\Entity\Article;

use Faker\Factory;

class ArticleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        for ($i = 0; $i < 10; $i++) {
            $article = new Article();
            $article->setTitre($faker->sentence(3));
            $article->setCategorie($faker->text(100));
            $article->setDate($faker->dateTimeThisYear());
            $article->setAuteur($faker->name());
            $article->setPrix($faker->randomFloat(2, 10, 100));
            $article->setResume($faker->text(200));
            $article->setCommentaire($faker->paragraph(3));

            $manager->persist($article);
        }

        $manager->flush();
    }
}
