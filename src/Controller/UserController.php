<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;


use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class UserController extends AbstractController
{
    //Affigage de la liste des utilisateurs
    #[Route('/utilisateur', name: 'utilisateur_index', methods: ['GET'])]
      public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UtilisateurController',
            'utilisateurs' => $utilisateurRepository->findAll(),
        ]);
    }

   // Recherche par FindBY
   #[Route('/utilisateurs-2', name: 'utilisateur_index_2', methods: ['GET'])]
      public function  findby(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findBy(
            ['noms' => 'Chartier', 'prenoms' => 'Joséphine', ''], // Critères de recherche 
            //['noms' => 'Chartier', 'prenoms' => 'Joséphine'], 
            ['id' => 'ASC'], // Ordre de Tri
            10, // Limit
            2  // Offset
         );
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UtilisateurController',
            'utilisateurs' => $utilisateurs,
        ]);

    }

/*
    #[Route('/utilisateur/{id}', name: 'utilisateur_show', methods: ['GET'])]
    public function affichage(Utilisateur $utilisateur): Response
    {
        return $this->render('user/affichage.html.twig', [
            'utilisateur' => $utilisateur,
        ]);
    }
*/

    #[Route('/utilisateur/{id}', name: 'utilisateur_affichage3', methods: ['GET'])]
    public function affichage($id, UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateur = $utilisateurRepository->find($id);
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'utilisateur' => $utilisateur,
        ]);
    }

    // Recherche par FindOneBY
    #[Route('/utilisateurs-3', name: 'utilisateur_affichage3', methods: ['GET'])]
    public function affichage_findOneBy($id, UtilisateurRepository $utilisateurRepository): Response
    {
            $utilisateur = $utilisateurRepository->findOneBy(
            ['noms' => 'Chartier', 'prenoms' => 'Joséphine' , 'id' => 51],
         
            
        );
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'utilisateur' => $utilisateur,
        ]);
    }

    // Recherche par v.	FINDBYX($VALEUR)
    #[Route('/utilisateurs-4', name: 'utilisateur_affichage3', methods: ['GET'])]
    public function affichage_findByNoms(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findByNoms('Renaud');
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs, 
        ]);
    }

   // Recherche par v.	Query 
    #[Route('/utilisateurs-5', name: 'utilisateur_liste_', methods: ['GET'])]
    public function affichage_findByPrenomss(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findByPrenoms();
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs,
        ]);
    }

    // Recherche par v.	FINDONEBYX($VALEUR) 
    #[Route('/utilisateurs-6', name: 'utilisateur6_affichage', methods: ['GET'])]
    public function findByPrenoms(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findByPrenoms();
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs,
        ]);
    }

    // recherche par Noms ASC
    #[Route('/utilisateurs-7', name: 'utilisateur_index_noms_asc', methods: ['GET'])]
    public function findNoms_ASC(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findNoms_ASC();
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs,
        ]);
    }


    // recherche par Prenoms ASC
    #[Route('/utilisateurs-8', name: 'utilisateur_index_prenoms_asc', methods: ['GET'])]
    public function findPrenoms_ASC(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findPrenoms_ASC();
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs,
        ]);
    }

  // recherche par Prenoms ASC
    #[Route('/utilisateurs-9', name: 'utilisateur_index_age_asc', methods: ['GET'])]
    public function findAge_ASC(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findAge_ASC();
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs,
        ]);
    }




}