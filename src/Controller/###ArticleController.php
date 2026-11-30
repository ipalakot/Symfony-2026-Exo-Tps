<?php

namespace App\Controller;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\ObjectManager;
use Symfony\Bridge\Doctrine\ArgumentResolver\EntityValueResolver;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormBuilderInterface; 
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Routing\Annotation\Route;


/********************************************** 
* CREATION - EDITION DES ARTICLES
* **********************************************/


#[Route('/articles', name: 'article_')]
final class ArticleController extends AbstractController
{
     public function __construct(private EntityManagerInterface $manager){

     }

    // Liste des articles
    // // #[Route(name: 'article_index', methods: ['GET'])]
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    }
    // Affichage d'un article
    // Route (yaml)
   // [Route('/articles/{id}', name: 'article_afficher', methods: ['GET'])]
    public function afficher(Article $article): Response
    {
        return $this->render('article/affichage.html.twig',[
            'article' => $article, 
        ]);
    }

  // Création d'un article
  #Route('/articles/ajouter', name: 'article_ajouter', methods: ['GET', 'POST'])
  public function ajouter(Request $request, EntityManagerInterface $manager): Response
  {
    $article = new Article();
    
    $article->setTitre('$faker->sentence(3)');
    $article->setCategorie('$faker->text(100)');
    $article->setDate($faker->dateTimeThisYear());
    $article->setAuteur('$faker->name()');
    $article->setPrix('$faker->randomFloat(2, 10, 100)');
    $article->setResume('$faker->text(200)');
    $article->setCommentaire('$faker->paragraph(3)');
    
    $manager->persist($article);
  
    $manager->flush();



  }
  
    




    // Edition d'un article

    // Suppression d'un article




}
