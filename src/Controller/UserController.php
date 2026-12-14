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
      #[Route('/utilisateur', name: 'utilisateur_index', methods: ['GET'])]
      public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UtilisateurController',
            'utilisateurs' => $utilisateurRepository->findAll(),
        ]);
    }

    #[Route('/utilisateurs-2', name: 'utilisateur_index_2', methods: ['GET'])]
      public function  findby(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findBy(
            ['noms' => 'Marchal'], 
            ['id' => 'ASC']);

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

    #[Route('/utilisateur/{id}', name: 'utilisateur_affichage', methods: ['GET'])]
    public function affichage($id, UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateur = $utilisateurRepository->find($id);
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'utilisateur' => $utilisateur,
        ]);
    }

    #[Route('/utilisateur/{id}', name: 'utilisateur_affichage', methods: ['GET'])]
    public function affichage_findOneBy($id, UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateur = $utilisateurRepository->findOneBy(['id' => $id]);
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'utilisateur' => $utilisateur,
        ]);
    }

}