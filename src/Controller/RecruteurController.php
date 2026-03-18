<?php

namespace App\Controller;

use App\Repository\OffreRepository;
use App\Repository\CandidatureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RecruteurController extends AbstractController
{
    #[Route('/recruteur/dashboard', name: 'app_recruteur_dashboard')]
    public function dashboard(
        OffreRepository $offreRepo,
        CandidatureRepository $candidatureRepo,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_RECRUTEUR');

        $user = $this->getUser();
        $conn = $em->getConnection();
        $recruiterId = $user->getId();

        // KPIs
        $totalOffres = $offreRepo->count(['recruteur' => $user]);
        $totalCandidatures = (int)$conn->fetchOne(
            "SELECT COUNT(*) FROM candidature c
             JOIN offre o ON c.offre_id = o.id
             WHERE o.recruteur_id = ?",
            [$recruiterId]
        );

        // Candidatures en attente
        $enAttente = (int)$conn->fetchOne(
            "SELECT COUNT(*) FROM candidature c
             JOIN offre o ON c.offre_id = o.id
             WHERE o.recruteur_id = ? AND c.status = 'en_attente'",
            [$recruiterId]
        );

        // Candidatures by status (for this recruiter)
        $statusRows = $conn->fetchAllAssociative(
            "SELECT c.status, COUNT(*) as total FROM candidature c
             JOIN offre o ON c.offre_id = o.id
             WHERE o.recruteur_id = ?
             GROUP BY c.status",
            [$recruiterId]
        );
        $statusData = ['en_attente' => 0, 'acceptee' => 0, 'refusée' => 0];
        foreach ($statusRows as $row) {
            $statusData[$row['status']] = (int)$row['total'];
        }

        // Candidatures per offer (top 5)
        $perOfferRows = $conn->fetchAllAssociative(
            "SELECT o.nom_offre, COUNT(c.id) as nb FROM candidature c
             JOIN offre o ON c.offre_id = o.id
             WHERE o.recruteur_id = ?
             GROUP BY o.id ORDER BY nb DESC LIMIT 5",
            [$recruiterId]
        );

        // Monthly candidatures received (last 6 months)
        $monthlyRows = $conn->fetchAllAssociative(
            "SELECT DATE_FORMAT(c.date_candidature, '%Y-%m') as month, COUNT(*) as total
             FROM candidature c
             JOIN offre o ON c.offre_id = o.id
             WHERE o.recruteur_id = ?
               AND c.date_candidature >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY month ORDER BY month ASC",
            [$recruiterId]
        );

        // Recent candidatures
        $recentCandidatures = $conn->fetchAllAssociative(
            "SELECT u.nom_et_prenom, o.nom_offre, c.status, c.date_candidature
             FROM candidature c
             JOIN offre o ON c.offre_id = o.id
             JOIN user u ON c.candidat_id = u.id
             WHERE o.recruteur_id = ?
             ORDER BY c.date_candidature DESC LIMIT 8",
            [$recruiterId]
        );

        return $this->render('recruteur/dashboard.html.twig', [
            'user'                => $user,
            'total_offres'        => $totalOffres,
            'total_candidatures'  => $totalCandidatures,
            'en_attente'          => $enAttente,
            'status_data'         => $statusData,
            'per_offer_rows'      => $perOfferRows,
            'monthly_rows'        => $monthlyRows,
            'recent_candidatures' => $recentCandidatures,
        ]);
    }
}