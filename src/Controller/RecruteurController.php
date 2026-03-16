<?php
// src/Controller/RecruteurController.php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RecruteurController extends AbstractController
{
    // #[Route('/recruteur/dashboard', name: 'app_recruteur_dashboard')]
    // public function dashboard(): Response
    // {
    //     $this->denyAccessUnlessGranted('ROLE_RECRUTEUR');
        
    //     return $this->render('recruteur/dashboard.html.twig', [
    //         'user' => $this->getUser(),
    //     ]);
    // }
}