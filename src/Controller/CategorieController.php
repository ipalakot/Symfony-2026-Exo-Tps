<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/categorie')]
final class CategorieController extends AbstractController
{
    // Affichage de la liste des Categories
    #[Route(name: 'categorie_index', methods: ['GET'])]
    public function index(CategorieRepository $categorieRepository): Response
    {
        return $this->render('categorie/index.html.twig', [
            'categories' => $categorieRepository->findAll(),
        ]);
    }

    // Creation d'une nouvelle categorie
    #[Route('/nouveau', name: 'app_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $categorie = new Categorie();
        $form = $this->createFormBuilder($categorie)
                    ->add('intitule')
                    ->add('description')
                    ->add('image')
                    ->getForm();
                    
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($categorie);
            $entityManager->flush();

            return $this->redirectToRoute('categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('categorie/nouveau.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    // Affichage d'une categorie à partir de son ID
    #[Route('/{id}', name: 'categorie_affichage', methods: ['GET'])]
    public function afficher(Categorie $categorie): Response
    {
        return $this->render('categorie/affichage.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    // Mettre à jour une categorie
    #[Route('/{id}/modifier', name: 'categorie_modif', methods: ['GET', 'POST'])]
    public function modifier(Request $request, Categorie $categorie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createFormBuilder($categorie)
                    ->add('intitule')
                    ->add('description')
                    ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('categorie/edition.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }
}
