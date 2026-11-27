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

#[Route('/article')]
final class ArticleController extends AbstractController
{
    #[Route(name: 'article_index', methods: ['GET'])]
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    }

    #[Route('/enregistrement', name: 'article_enregistrement', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $manager): Response
    {
        $article = new Article();
        $article->setTitre('Artuicle N°1');
        $article->setCategorie('Livre');
        $article->setDate(new \DateTime());
        $article->setAuteur('Benghassy');
        $article->setPrix(12.2);
        $article->setResume('JE FAIS UN PETIT RESUME');
    $article->setCommentaire('BEST COMMENATIRE');
    
    $manager->persist($article);
  
    $manager->flush();

        return $this->render('article/nouveau.html.twig', [
            'article' => $article,
            
        ]);
    }



    #[Route('/enregistrement2', name: 'article_enregistrement2', methods: ['GET', 'POST'])]
    public function new2(Request $request, EntityManagerInterface $manager): Response
    {
           
        // 1 - Creer l'instance de l'objet Article
        $article = new Article();
        
        // 2 - Creer le formulaire pour l'objet Article
       $form = $this->createFormBuilder($article)
                ->add('titre')
                ->add('categorie')
                ->add('date')
                ->add('auteur')
                ->add('prix')
                ->add('resume')
                ->add('commentaire')

                
                ->getForm();
            
        // 3. Intercepter la requête HTTP (remplit automatiquement $article)
                $form->handleRequest($request);


        // 4. Vérifier si le formulaire est soumis et valide
        if ($form->isSubMitted() && $form->isValid()) {

            // 5. Persister l'objet Article dans la base de données
            $manager->persist($article);

            // 6. Exécuter la requête SQL pour enregistrer l'article
            $manager->flush();
        }

        // 7.  renvoyer le formulaire à la vue pour l'affichage
        return $this->render('article/nouveau.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }



    #[Route('/{id}', name: 'article_affichage', methods: ['GET'])]
    public function show(Article $article): Response
    {
        return $this->render('article/affichage.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }


}
