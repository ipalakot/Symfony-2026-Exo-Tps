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
   // #[Route(name: 'app_article_index', methods: ['GET'])]
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    }

    #[Route('/nouveau', name: 'article_nouveau', methods: ['GET', 'POST'])]
    public function ajouter(Request $request, EntityManagerInterface $entityManager): Response
    {
        $article = new Article();
        //$form = $this->createForm(ArticleType::class, $article);
        $form = $this->createFormBuilder($article)

         ->add('titre')
            ->add('categorie')
           // ->add('images')
            ->add('date')
            ->add('auteur')
            ->add('prix')
            ->add('resume')
            ->add('commentaire')
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($article);
            $entityManager->flush();

            return $this->redirectToRoute('article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article/nouveau.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'article_affichage', methods: ['GET'])]
    public function afficher(Article $article): Response
    {
        return $this->render('article/affichage.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/{id}/modifier', name: 'article_modif', methods: ['GET', 'POST'])]
    public function modifier(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        //$form = $this->createForm(ArticleType::class, $article);
        $form = $this->createFormBuilder($article)

            ->add('titre')
            ->add('categorie')
           // ->add('images')
            ->add('date')
            ->add('auteur')
            ->add('prix')
            ->add('resume')
            ->add('commentaire')
        
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article/modifier.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_article_delete', methods: ['POST'])]
    public function delete(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$article->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($article);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
    }
}
