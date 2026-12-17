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

    //Affichage de la liste des utilisateurs avec findBy
    #[Route('/utilisateurs-2', name: 'utilisateur_index_2', methods: ['GET'])]
      public function  index2(UtilisateurRepository $utilisateurRepository): Response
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

    //Affichage d'un utilisateur avec find
    #[Route('/utilisateur/{id}', name: 'utilisateur_affichage', methods: ['GET'])]
    public function affichage($id, UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateur = $utilisateurRepository->find($id);
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'utilisateur' => $utilisateur,
        ]);
    }
   
    //Affichage d'un utilisateur avec findOneBy
    #[Route('/utilisateur-3', name: 'utilisateur_affichage_3', methods: ['GET'])]
    public function affichage_findOneBy( UtilisateurRepository $utilisateurRepository): Response
    {
            $utilisateur = $utilisateurRepository->findOneBy(
            ['noms' => 'Chartier', 'prenoms' => 'Joséphine' , 'id' => 51],
         
            
        );
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'utilisateur' => $utilisateur,
        ]);
    }


    //Affichage d'un utilisateur avec findBy($valeur)
    #[Route('/utilisateur-4', name: 'utilisateur_affichage_4', methods: ['GET'])]
    public function affichage_findByNoms( UtilisateurRepository $utilisateurRepository): Response
    {
            $utilisateurs = $utilisateurRepository->findByNoms('Barbier' );
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs,
        ]);
    }

    //Affichage d'un utilisateur avec findOneBy($valeur)
    #[Route('/utilisateur-5', name: 'utilisateur_affichage_5', methods: ['GET'])]
    public function affichage_findOneByNoms( UtilisateurRepository $utilisateurRepository): Response
    {
            $utilisateurs = $utilisateurRepository->findOneByNoms('Barbier' );
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'utilisateurs' => $utilisateurs,
        ]);
    }

}