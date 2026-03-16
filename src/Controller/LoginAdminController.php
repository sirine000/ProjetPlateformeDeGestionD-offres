<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class LoginAdminController extends AbstractController
{

    
//    #[Route('/loginAdmin', name: 'app_login_admin')]
//     public function index(AuthenticationUtils $authenticationUtils): Response
//     {
//         // Rediriger vers le tableau de bord si l'utilisateur est déjà authentifié
//         if ($this->getUser() && $this->isGranted('ROLE_ADMIN')) {
//             return $this->redirectToRoute('app_dashboard');
//         }

//         // Récupérer l'erreur de connexion s'il y en a une
//         $error = $authenticationUtils->getLastAuthenticationError();
        
//         // Dernier nom d'utilisateur entré par l'utilisateur
//         $lastUsername = $authenticationUtils->getLastUsername();

//         return $this->render('login_admin/index.html.twig', [
//             'last_username' => $lastUsername,
//             'error' => $error,
//         ]);
//     }

    // #[Route('/dashboard', name: 'app_dashboard')]
    // public function dashboard(): Response
    // {
    //     // $this->denyAccessUnlessGranted('ROLE_ADMIN');

    //     return $this->render('dashboard/index.html.twig', [
    //         'user' => $this->getUser(),
    //     ]);
    
    // }

   

    #[Route('/forgot_password', name: 'app_forgot_password')]
    public function forgotPassword(): Response
    {
        return $this->render('login_admin/Forgot_password.html.twig', [
            'controller_name' => 'LoginAdminController',
        ]);
    }

    #[Route('/toDashboard', name: 'toDashboard')]
    public function toDashboard(): Response
    {
        return $this->render('dashboard/index.html.twig', [
            'controller_name' => 'LoginAdminController',
        ]);
    }

    #[Route('/register', name: 'app_register')]
    public function registerAdmin(): Response
    {
        return $this->render('login_admin/registerAdmin.html.twig', [
            'controller_name' => 'LoginAdminController',
        ]);
    }

    #[Route('/base', name: 'app_base')]
    public function base(): Response
    {
        return $this->render('/base.html.twig', [
            'controller_name' => 'LoginAdminController',
        ]);
    }

    #[Route('/baseA', name: 'app_baseA')]
    public function bases(): Response
    {
        return $this->render('baseAccueil.html.twig', [
            'controller_name' => 'LoginAdminController',
        ]);
    }
}