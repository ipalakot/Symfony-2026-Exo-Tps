<?php

namespace App\Controller;

use App\Entity\Membre;
use App\Repository\MembreRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
    // Ajout des membres
    // Edition de Membre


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
