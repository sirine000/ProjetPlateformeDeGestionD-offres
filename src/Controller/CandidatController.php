<?php
// src/Controller/CandidatController.php

namespace App\Controller;

use App\Repository\CvRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CandidatController extends AbstractController
{
    // #[Route('/candidat/dashboard', name: 'app_candidat_dashboard')]
    // public function dashboard(): Response
    // {
    //             $this->denyAccessUnlessGranted('ROLE_CANDIDAT');

    //     return $this->render('baseCandidat.html.twig');
    // }
#[Route('/candidat/dashboard', name: 'app_candidat_dashboard')]
    public function dashboards(CvRepository $cvRepository): Response
    {
        // Récupérer le CV du candidat connecté (un seul CV par candidat)
        $cv = $cvRepository->findOneBy(['candidat' => $this->getUser()]);

        return $this->render('candidat/dashboard.html.twig', [
            'cv' => $cv,  // Passer 'cv' au template
        ]);
    }

  #[Route('/recruteur/dashboard', name: 'app_recruteur_dashboard')]
    public function dashboardr(): Response
    {
                $this->denyAccessUnlessGranted('ROLE_RECRUTEUR');

        return $this->render('baseRecruteur.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

}