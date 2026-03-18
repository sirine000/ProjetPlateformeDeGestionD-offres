<?php

namespace App\Controller\frontController;

use App\Repository\OffreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class loginController extends AbstractController
{
    #[Route('/', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(AuthenticationUtils $authenticationUtils,OffreRepository $offreRepository): Response
    {

        // Si l'utilisateur est déjà connecté, rediriger selon son rôle
        if ($this->getUser()) {
            $roles = $this->getUser()->getRoles();
            $this->addFlash('info', 'Déjà connecté en tant que ' . $this->getUser()->getUserIdentifier());
            
            if (in_array('ROLE_ADMIN', $roles)) {
                return $this->redirectToRoute('app_admin_dashboard');
            } elseif (in_array('ROLE_RECRUTEUR', $roles)) {
                return $this->redirectToRoute('app_recruteur_dashboard');
            } elseif (in_array('ROLE_CANDIDAT', $roles)) {
                return $this->redirectToRoute('app_candidat_dashboard');
            }
            
            return $this->redirectToRoute('app_accueil');
        }

        // Récupérer l'erreur de connexion (s'il y en a une)
        $error = $authenticationUtils->getLastAuthenticationError();
        // Récupérer le dernier nom d'utilisateur saisi
        $lastUsername = $authenticationUtils->getLastUsername();
       return $this->render('front/accueil/index.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
            'offres' => $offreRepository->findBy([], ['id' => 'DESC'], 5), // Ajout des offres
            'role' => 'candidate', // Ajout du role
        ]);
    }

  
}