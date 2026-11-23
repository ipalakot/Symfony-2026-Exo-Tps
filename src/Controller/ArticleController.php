<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;



    /********************************************** 
     * CREATION - EDITION DES ARTICLES
     * **********************************************/
    
final class ArticleController extends AbstractController
{
    // Liste des articles
    // // #[Route(name: 'article_index', methods: ['GET'])]
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    }

    
    // Création d'un article
    // Création d'un article
    #[Route('/nouveau', name: 'app_article2_new', methods: ['GET', 'POST'])]
      public function nouveau(Request $request, EntityManagerInterface $manager): Response
    {
        $article = new Article();
        
        $form = $this->createFormBuilder($article)
        //$form = $this->createForm(ArticleType::class, $article);

            ->add('titre')
            ->add('categorie')
           // ->add('images')
            ->add('date')
            ->add('auteur')
            ->add('prix')
            ->add('resume')
            ->add('commentaire')
            ->getForm();
            
        // 3. Intercepter la requête HTTP (remplit automatiquement $article)
        $form->handleRequest($request);

        if ($form->isSubMitted() && $form->isValid()) {
            $manager->persist($article);
            $manager->flush();

            return $this->redirectToRoute('articles_index', ['id' => $article->getId()]);
        }

        return $this->render('article/new.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }
  


}
