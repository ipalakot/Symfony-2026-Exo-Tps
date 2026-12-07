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
    public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UtilisateurController',
            'utilisateurs' => $utilisateurRepository->findAll(),
        ]);
    }


    #[Route('/{id}', name: 'user_affichage', methods: ['GET'])]
    public function affichage($id, UserRepository $userpo): Response
    {
        $user = $userpo->find($id); //find($id)
        return $this->render('user/affichage.html.twig', [
            'controller_name' => 'UserController',
            'user' => $user,
        ]);
    }
}
