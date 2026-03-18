<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Entity\Candidat;
use App\Entity\Recruteurs;
use App\Entity\Offre;
use App\Entity\Candidature;
use App\Repository\UserRepository;
use App\Repository\CandidatRepository;
use App\Repository\RecruteursRepository;
use App\Repository\OffreRepository;
use App\Repository\CandidatureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/dashboard', name: 'app_admin_dashboard')]
    public function index(
        CandidatRepository $candidatRepo,
        RecruteursRepository $recruteurRepo,
        OffreRepository $offreRepo,
        CandidatureRepository $candidatureRepo,
        EntityManagerInterface $em
    ): Response {
        $conn = $em->getConnection();

        // --- KPI stats ---
        $totalCandidats   = $candidatRepo->count([]);
        $totalRecruteurs  = $recruteurRepo->count([]);
        $totalOffres      = $offreRepo->count([]);
        $totalCandidatures = $candidatureRepo->count([]);

        $activeCandidats  = $candidatRepo->count(['isActive' => true]);
        $activeRecruteurs = $recruteurRepo->count(['isActive' => true]);

        // --- Chart 1: Candidatures by status ---
        $statusRows = $conn->fetchAllAssociative(
            "SELECT status, COUNT(*) as total FROM candidature GROUP BY status"
        );
        $candidatureStats = ['en_attente' => 0, 'acceptee' => 0, 'refusée' => 0];
        foreach ($statusRows as $row) {
            $candidatureStats[$row['status']] = (int)$row['total'];
        }

        // --- Chart 2: Offers by contract type ---
        $contractRows = $conn->fetchAllAssociative(
            "SELECT type_contrat, COUNT(*) as total FROM offre GROUP BY type_contrat ORDER BY total DESC"
        );

        // --- Chart 3: Monthly registrations (last 6 months) ---
        $monthRows = $conn->fetchAllAssociative(
            "SELECT DATE_FORMAT(date_de_creation, '%Y-%m') as month, COUNT(*) as total
             FROM user
             WHERE date_de_creation >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY month ORDER BY month ASC"
        );

        // --- Recently active recruiters ---
        $topRecruteurs = $conn->fetchAllAssociative(
            "SELECT u.nom_et_prenom, COUNT(o.id) as nb_offres
             FROM user u
             LEFT JOIN offre o ON o.recruteur_id = u.id
             WHERE u.discr = 'recruteurs'
             GROUP BY u.id ORDER BY nb_offres DESC LIMIT 5"
        );

        return $this->render('admin/dashboard.html.twig', [
            'stats' => [
                'candidates'    => $totalCandidats,
                'recruiters'    => $totalRecruteurs,
                'offers'        => $totalOffres,
                'candidatures'  => $totalCandidatures,
                'activeCandidats'  => $activeCandidats,
                'activeRecruteurs' => $activeRecruteurs,
            ],
            'recent_offers'       => $offreRepo->findBy([], ['id' => 'DESC'], 5),
            'candidature_stats'   => $candidatureStats,
            'contract_rows'       => $contractRows,
            'month_rows'          => $monthRows,
            'top_recruteurs'      => $topRecruteurs,
        ]);
    }

    #[Route('/recruiters', name: 'app_admin_recruiters')]
    public function recruiters(RecruteursRepository $recruteurRepo): Response
    {
        return $this->render('admin/recruiters.html.twig', [
            'recruiters' => $recruteurRepo->findAll(),
        ]);
    }

    #[Route('/candidates', name: 'app_admin_candidates')]
    public function candidates(CandidatRepository $candidatRepo, CandidatureRepository $candidatureRepo): Response
    {
        return $this->render('admin/candidates.html.twig', [
            'candidates' => $candidatRepo->findAll(),
        ]);
    }

    #[Route('/user/{id}/toggle', name: 'app_admin_user_toggle', methods: ['POST'])]
    public function toggleUser(User $user, EntityManagerInterface $em): Response
    {
        $user->setIsActive(!$user->isIsActive());
        $em->flush();

        $this->addFlash('success', sprintf('Le compte de %s a été %s.', 
            $user->getNomEtPrenom(), 
            $user->isIsActive() ? 'activé' : 'désactivé'
        ));

        return $this->redirectToRoute($user instanceof Recruteurs ? 'app_admin_recruiters' : 'app_admin_candidates');
    }
}
