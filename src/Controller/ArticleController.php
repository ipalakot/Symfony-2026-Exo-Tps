<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Membre;
use App\Entity\Categorie;
use App\Entity\Commentaire;
use App\Repository\CategorieRepository;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;


use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/articles')]
final class ArticleController extends AbstractController
{
    
    #[Route(('/articles'), name: 'article_index', methods: ['GET'])]
      //Affichage de tous les articles
    #[Route(name: 'article_index', methods: ['GET'])]
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    } 

    //usingFindBy
    #[Route(('/articles-2'), name: 'article-2_index', methods: ['GET'])]
    public function index2(ArticleRepository $articleRepository): Response
    {
       $articles = $articleRepository->findBy(
        ['prix' => 77.79],
        ); 
        return $this->render('article/index.html.twig', [
            'articles' => $articles,
        ]);
    }
/*
    //Creation d'un article Sans Formaulaire
    #[Route('/articles/nouveau', name: 'article_enregistrement', methods: ['GET', 'POST'])]
    public function creer(Request $request, EntityManagerInterface $manager): Response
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

    //Creation d'un article avec Formaulaire
    #[Route('/articles/ajout', name: 'article_enregistrement2', methods: ['POST'])]
    public function ajouter(Request $request, EntityManagerInterface $manager): Response
    {
           
        // 1 - Creer l'instance de l'objet Article
        $article = new Article();
        
        // 2 - Creer le formulaire pour l'objet Article
       $form = $this->createFormBuilder($article)
                ->add('titre')
                ->add('categorie', EntityType::class,[
                    'class'=> Categorie::class,
                    'choice_label'=> "intitule"
                ] )

                ->add('date')
                ->add('auteur', EntityType::class, [
                    'class' => Membre::class,
                    'choice_label' => "noms",
                ])
                ->add('prix')
                ->add('resume')
               // ->add('commentaire')

                ->getForm();
            
        // 3. Intercepter la requête HTTP (remplit automatiquement $article)
                $form->handleRequest($request);


        // 4. Vérifier si le formulaire est soumis et valide
        if ($form->isSubMitted() && $form->isValid()) {

            // 5. Persister l'objet Article dans la base de données
            $manager->persist($article);

            // 6. Exécuter la requête SQL pour enregistrer l'article
            $manager->flush();

            return $this->redirectToRoute('article_index', [], Response::HTTP_SEE_OTHER);
        }

        // 7.  renvoyer le formulaire à la vue pour l'affichage
        return $this->render('article/nouveau.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

    //Affichage d'un article à partir de sons ID
    //Affichage des commentaires liés à cet article,
   /* #[Route('/{id}', name: 'article_affichage', methods: ['GET', 'POST'])]
    public function afficher(Article $article, Request $request, EntityManagerInterface $manager): Response
    {
        $commentaire = new Commentaire();
        $commentaireForm = $this->createFormBuilder($commentaire)
                                ->add('auteur')
                                ->add('date')
                                ->add('contenu')
                                ->getForm();

        $commentaireForm->handleRequest($request);

        if ($commentaireForm->isSubmitted() && $commentaireForm->isValid()) {
            //$commentaire->setDate(new \DateTime())
            $commentaire->setArticle($article);

            $manager->persist($commentaire);
            $manager->flush();
            
            return $this->redirectToRoute('article_affichage', [
                'id' => $article->getId(),
            ]);
        }
        
        return $this->render('article/affichage.html.twig', [
            'article' => $article,
            'commentaireForm' => $commentaireForm,
        ]);
    }
 */

    //Affichage d'un article à partir de son /ID
    #[Route('/articles/{id}', name: 'article_affichage', methods: ['GET', 'POST'])]
     public function affichage($id, ArticleRepository $articleRepository): Response
     {
        $articles = $articleRepository->find($id); //find($id) 
            return $this->render ('article/affichage.html.twig', [
                'controller_name' => 'ArticleController',
                'articles' => $articles,
            ]);

     }


    //Modification d'un Article
    #[Route('/articles/{id}/edition', name: 'article_edition', methods: ['GET', 'POST'])]
    public function editer(Request $request, Article $article, EntityManagerInterface $manager): Response
    {
                 
    // 2 - Creer le formulaire pour l'objet Article
       $form = $this->createFormBuilder($article)
                ->add('titre')
                ->add('categorie', EntityType::class, [
                    'class' => Categorie::class,
                    'choice_label' => "intitule",
                ])
                ->add('date')
                ->add('auteur', EntityType::class, [
                    'class' => Membre::class,
                    'choice_label' => "noms",
                ])
                ->add('prix')
                ->add('resume')
                ->add('commentaire')

                ->getForm();
    
    // 3. Intercepter la requête HTTP (remplit automatiquement $article)
                $form->handleRequest($request);

    // 4. Vérifier si le formulaire est soumis et valide
        if ($form->isSubMitted() && $form->isValid()) {

    // 6. Exécuter la requête SQL pour enregistrer l'article
            $manager->flush();

             return $this->redirectToRoute('article_index', [], Response::HTTP_SEE_OTHER);
        }

    // 7.  renvoyer le formulaire à la vue pour l'affichage
        return $this->render('article/edition.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }






      // Affichage des articles avec findBy par ordre croissant de titre

#[Route('/articles-2', name: 'article_index_2', methods: ['GET'])]
public function index2(ArticleRepository $articleRepository): Response
{
    $articles = $articleRepository->findBy(
        [],                 // Critères de recherche : aucun
        ['titre' => 'ASC'], // Ordre de tri croissant
        10,                 // Limit : maximum 10 articles
        2                   // Offset : ignorer les 2 premiers articles
    );

    return $this->render('article/index.html.twig', [
        'controller_name' => 'ArticleController',
        'articles' => $articles,
    ]);
}


 // Affichage des articles avec createQueryBuilder par ordre croissant donc le prix est sup a 10
 // car signe sup ce fait uniquement avec le createQueryBuilder

#[Route('/articles-3', name: 'article_index_3', methods: ['GET'])]
public function index3(ArticleRepository $articleRepository): Response
{
    $articles = $articleRepository->createQueryBuilder('article')
        ->where('article.prix > 10')
        ->orderBy('article.prix', 'ASC')
        ->getQuery()
        ->getResult();

    return $this->render('article/index.html.twig', [
        'controller_name' => 'ArticleController',
        'articles' => $articles,
    ]);
}

// Affiche en ordre croissant (ID / Titre / Catégorie / Prix)

#[Route('/articles-4', name: 'article_index_4', methods: ['GET'])]
public function index4(ArticleRepository $articleRepository): Response
{
    $articles = $articleRepository->findBy(
        [], 
        [
            'id' => 'ASC',
            'titre' => 'ASC',
            'categorie' => 'ASC',
            'prix' => 'ASC'
        ]
    );

    return $this->render('article/index.html.twig', [
        'controller_name' => 'ArticleController',
        'articles' => $articles,
    ]);
}


// Affichage des catégories en ordre croissant (Titre)

#[Route('/categories-2', name: 'categorie_index_2', methods: ['GET'])]
public function liste2(CategorieRepository $categorieRepository): Response
{
    $categories = $categorieRepository->findBy(
        [],
        [
            'intitule' => 'ASC'
        ]
    );

    return $this->render('categorie/index.html.twig', [
        'categories' => $categories,
    ]);
}

}