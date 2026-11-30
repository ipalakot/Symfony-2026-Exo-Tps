<?php

namespace App\Controller;

use App\Entity\Membre;
use App\Repository\MembreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/membres')]

final class MembreController extends AbstractController
{
    // Liste des Membres
    #[Route(name: 'membres_index', methods: ['GET'])]
    public function liste(MembreRepository $membreRepository): Response
    {
        return $this->render('membre/liste.html.twig', [
            'membres' => $membreRepository->findAll(),
        ]);
    }

    // Affichage de Membre
    // Ajout de nouveaux membres
    #[Route('/nouveau', name: 'membres_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(Request $request, EntityManagerInterface $entityManager): Response
    {
        // 1 - Creer l'instance de l'objet Membre
        $membre = new Membre();

        // 2 - Creer le formulaire pour l'objet Membre
        $form = $this->createFormBuilder($membre)
            ->add('noms')
            ->add('prenoms')
            ->add('fonction')
            ->add('datemploi')

         // 3 - Recuperer les données du formulaire 
            ->getForm();

       // 4 - Intercepter la requete du formulaire
        $form->handleRequest($request);

        // 5 - Verifier si le formulaire est soumis et valide
        if ($form->isSubmitted() && $form->isValid()) {

        // 6 - persist et flush de l'objet Membre
            $entityManager->persist($membre);
            $entityManager->flush();

            return $this->redirectToRoute('membres_index', [], Response::HTTP_SEE_OTHER);
        }
        
        // 7 - Afficher le formulaire dans la vue
        return $this->render('membre/nouveau.html.twig', [
            'membre' => $membre,
            'form' => $form,
        ]);
    }
    // Edition de Membre
    #[Route('/{id}', name: 'membres_affichage', methods: ['GET'])]
    public function afficher(Membre $membre): Response
    {
        return $this->render('membres/affiche.html.twig', [
            'membre' => $membre,
        ]);
    }


    #[Route('/membre', name: 'app_membre')]
    public function index(): Response
    {
    $etudiants = [
            ['prenom' => 'Hayate', 'nom' => 'El Garri'],
            ['prenom' => 'Romain', 'nom' => 'Giaretti'],
            ['prenom' => 'Charlie', 'nom' => 'Dubois '],
        ];

        return $this->render('membre/index.html.twig', [
            'controller_name' => 'MembreController',
            'prenom2' => 'Moussa',  // Ajout d'une variable supplémentaire
            'etudiants' => $etudiants,
        ]);
    }

    public function moyenne(): Response
    {
        $etudiants = [
            ['prenom' => 'Pierre', 'analyse' => 10, 'algorithme' => 8, 'programmation' => 10, 'recherche' => 10],
            ['prenom' => 'Paul', 'analyse' => 11, 'algorithme' => 10, 'programmation' => 11, 'recherche' => '11'],
            ['prenom' => 'Jacques', 'analyse' => 9, 'algorithme' => 15, 'programmation' => 14, 'recherche' => 9],
            ['prenom' => 'Delphine', 'analyse' => 15, 'algorithme' => 18, 'programmation' => 17, 'recherche' => 14]
        ];


        return $this->render('Membre/membreMoyenne.html.twig',
        ['etudiants' => $etudiants]
        );    
    }

    public function membreId(): Response
    {
        return $this->redirectToRoute('app_membre');
    }
    
    public function membreSalarie(MembreRepository $membreRepository): Response
    {
        return $this->render('membre/membreSalaries.html.twig', [
            'membres' => $membreRepository->findAll(),
        ]);
    }
}
