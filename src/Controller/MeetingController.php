<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\Offre;
use App\Entity\Candidature;
use App\Entity\User;
use App\Repository\MeetingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Psr\Log\LoggerInterface;

#[Route('/meeting')]
class MeetingController extends AbstractController
{
    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    #[Route('/calendar', name: 'app_meeting_calendar')]
    #[IsGranted('ROLE_RECRUTEUR')]
    public function calendar(EntityManagerInterface $entityManager): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        
        $offres = $entityManager->getRepository(Offre::class)
            ->findBy(['recruteur' => $user], ['id' => 'DESC']);

        $allCandidatures = $entityManager->getRepository(Candidature::class)->findAll();
        
        $candidaturesParOffre = [];
        foreach ($allCandidatures as $candidature) {
            if ($candidature->getOffre() && 
                $candidature->getOffre()->getRecruteur() && 
                $candidature->getOffre()->getRecruteur()->getId() === $user->getId()) {
                
                $offreId = $candidature->getOffre()->getId();
                if (!isset($candidaturesParOffre[$offreId])) {
                    $candidaturesParOffre[$offreId] = [];
                }
                $candidaturesParOffre[$offreId][] = $candidature;
            }
        }

        return $this->render('meeting/calendar.html.twig', [
            'offres' => $offres,
            'candidaturesParOffre' => $candidaturesParOffre,
        ]);
    }

    #[Route('/candidate/calendar', name: 'app_meeting_candidate_calendar')]
    #[IsGranted('ROLE_CANDIDAT')]
    public function candidateCalendar(): Response
    {
        return $this->render('meeting/candidate_calendar.html.twig');
    }

    private function getStatusColor(string $status): string
    {
        return match($status) {
            'confirmed' => '#28a745',
            'cancelled' => '#dc3545',
            'completed' => '#6c757d',
            default => '#007bff',
        };
    }

    #[Route('/{id}/details', name: 'app_meeting_details', methods: ['GET'])]
    public function details(Meeting $meeting): Response
    {
        $user = $this->getUser();

        if (!$this->isGranted('ROLE_RECRUTEUR') && $meeting->getCandidat() !== $user) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('meeting/_details.html.twig', [
            'meeting' => $meeting,
            'isRecruteur' => $this->isGranted('ROLE_RECRUTEUR'),
        ]);
    }

    #[Route('/quick-create', name: 'app_meeting_quick_create', methods: ['POST'])]
    public function quickCreate(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $this->logger->info('🚀 DÉBUT quickCreate');

        try {
            // 1. Validation de l'authentification
            /** @var User|null $recruteur */
            $recruteur = $this->getUser();
            if (!$recruteur) {
                $this->logger->error('❌ Utilisateur non authentifié');
                return $this->json(['success' => false, 'message' => 'Non authentifié'], 401);
            }

            // 2. Récupération et validation des données
            $candidatureId = $request->request->get('candidatureId');
            $meetingType = $request->request->get('meetingType');
            $startTimeStr = $request->request->get('startTime');
            $endTimeStr = $request->request->get('endTime');
            $description = $request->request->get('description', '');
            $meetingLink = $request->request->get('meetingLink', '');

            $this->logger->info('📥 Données reçues:', [
                'candidatureId' => $candidatureId,
                'meetingType' => $meetingType,
                'startTime' => $startTimeStr,
                'endTime' => $endTimeStr,
            ]);

            // Validation des champs requis
            if (!$candidatureId || !$meetingType || !$startTimeStr || !$endTimeStr) {
                $this->logger->warning('❌ Données manquantes');
                return $this->json([
                    'success' => false, 
                    'message' => 'Tous les champs obligatoires doivent être remplis'
                ], 400);
            }

            // 3. Récupération de la candidature
            $candidature = $em->getRepository(Candidature::class)->find($candidatureId);
            if (!$candidature) {
                $this->logger->error('❌ Candidature non trouvée: ID ' . $candidatureId);
                return $this->json([
                    'success' => false, 
                    'message' => 'Candidature introuvable'
                ], 404);
            }

            // 4. Validation du candidat
            $candidat = $candidature->getCandidat();
            if (!$candidat) {
                $this->logger->error('❌ Candidat manquant pour candidature ID: ' . $candidatureId);
                return $this->json([
                    'success' => false, 
                    'message' => 'Candidat introuvable'
                ], 400);
            }

            if (!$candidat->getEmail()) {
                $this->logger->error('❌ Email candidat manquant');
                return $this->json([
                    'success' => false, 
                    'message' => 'Email du candidat manquant'
                ], 400);
            }

            // 5. Validation de l'offre
            $offre = $candidature->getOffre();
            if (!$offre) {
                $this->logger->error('❌ Offre manquante');
                return $this->json([
                    'success' => false, 
                    'message' => 'Offre introuvable'
                ], 400);
            }

            // Vérification que l'offre appartient au recruteur
            if ($offre->getRecruteur()->getId() !== $recruteur->getId()) {
                $this->logger->error('❌ Tentative d\'accès non autorisé à l\'offre');
                return $this->json([
                    'success' => false, 
                    'message' => 'Accès non autorisé à cette offre'
                ], 403);
            }

            $this->logger->info('✅ Candidature et candidat validés', [
                'candidat' => $candidat->getNomEtPrenom(),
                'offre' => $offre->getNomOffre(),
            ]);

            // 6. Parsing et validation des dates
            try {
                $start = new \DateTime($startTimeStr);
                $end = new \DateTime($endTimeStr);
                
                $this->logger->info('✅ Dates parsées:', [
                    'start' => $start->format('Y-m-d H:i:s'),
                    'end' => $end->format('Y-m-d H:i:s'),
                ]);

                // Validation logique des dates
                if ($end <= $start) {
                    return $this->json([
                        'success' => false, 
                        'message' => 'L\'heure de fin doit être après l\'heure de début'
                    ], 400);
                }

                // Vérifier que la date n'est pas dans le passé
                $now = new \DateTime();
                if ($start < $now) {
                    return $this->json([
                        'success' => false, 
                        'message' => 'Impossible de créer un rendez-vous dans le passé'
                    ], 400);
                }

            } catch (\Exception $dateError) {
                $this->logger->error('❌ Erreur parsing dates: ' . $dateError->getMessage());
                return $this->json([
                    'success' => false, 
                    'message' => 'Format de date invalide: ' . $dateError->getMessage()
                ], 400);
            }

            // 7. Création du meeting
            $meeting = new Meeting();
            $meeting->setOffre($offre)
                    ->setCandidat($candidat)
                    ->setRecruteur($recruteur)
                    ->setTitle($meetingType)
                    ->setStartTime($start)
                    ->setEndTime($end)
                    ->setDescription($description)
                    ->setStatus('planned');

            // Ajouter le lien uniquement s'il est fourni et valide
            if ($meetingLink && filter_var($meetingLink, FILTER_VALIDATE_URL)) {
                $meeting->setMeetingLink($meetingLink);
            }

            $this->logger->info('✅ Meeting créé en mémoire');

            // 8. Persistance en base de données
            try {
                $em->persist($meeting);
                $em->flush();
                
                $this->logger->info('💾 Meeting persisté - ID: ' . $meeting->getId());
            } catch (\Exception $dbError) {
                $this->logger->error('❌ Erreur base de données: ' . $dbError->getMessage());
                return $this->json([
                    'success' => false, 
                    'message' => 'Erreur lors de l\'enregistrement: ' . $dbError->getMessage()
                ], 500);
            }

            // 9. Réponse de succès
            return $this->json([
                'success' => true,
                'message' => 'Rendez-vous créé avec succès !',
                'meeting' => [
                    'id' => $meeting->getId(),
                    'title' => $meetingType . ' - ' . $candidat->getNomEtPrenom(),
                    'start' => $start->format('Y-m-d\TH:i:s'),
                    'end' => $end->format('Y-m-d\TH:i:s'),
                    'backgroundColor' => '#007bff',
                    'extendedProps' => [
                        'status' => 'planned',
                        'candidat' => $candidat->getNomEtPrenom(),
                        'email' => $candidat->getEmail(),
                        'offre' => $offre->getNomOffre(),
                        'entreprise' => $offre->getEntreprise(),
                        'description' => $description,
                        'meetingLink' => $meetingLink ?: '',
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            $this->logger->error('💥 ERREUR 500 quickCreate: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return $this->json([
                'success' => false,
                'message' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/api/events', name: 'app_meeting_api_events')]
    #[IsGranted('ROLE_RECRUTEUR')]
    public function apiEvents(EntityManagerInterface $em): JsonResponse
    {
        try {
            /** @var User $user */
            $user = $this->getUser();

            $this->logger->info('Chargement des événements pour: ' . $user->getEmail());

            $meetings = $em->getRepository(Meeting::class)->findBy(
                ['recruteur' => $user],
                ['startTime' => 'ASC']
            );

            $events = [];

            foreach ($meetings as $meeting) {
                if (!$meeting->getOffre() || !$meeting->getCandidat()) {
                    continue;
                }

                $events[] = [
                    'id' => $meeting->getId(),
                    'title' => $meeting->getTitle() . ' - ' . $meeting->getCandidat()->getNomEtPrenom(),
                    'start' => $meeting->getStartTime()->format('Y-m-d\TH:i:s'),
                    'end' => $meeting->getEndTime()->format('Y-m-d\TH:i:s'),
                    'backgroundColor' => $this->getStatusColor($meeting->getStatus()),
                    'extendedProps' => [
                        'entreprise' => $meeting->getOffre()->getEntreprise(),
                        'offre' => $meeting->getOffre()->getNomOffre(),
                        'candidat' => $meeting->getCandidat()->getNomEtPrenom(),
                        'email' => $meeting->getCandidat()->getEmail(),
                        'meetingType' => $meeting->getTitle(),
                        'meetingLink' => $meeting->getMeetingLink() ?? '',
                        'description' => $meeting->getDescription() ?? '',
                        'status' => $meeting->getStatus(),
                        'recruteur' => $meeting->getRecruteur()->getNomEtPrenom(),
                    ]
                ];
            }

            return $this->json($events);

        } catch (\Exception $e) {
            $this->logger->error('Erreur apiEvents: ' . $e->getMessage());
            return $this->json(['error' => 'Erreur serveur'], 500);
        }
    }

    #[Route('/api/candidate-events', name: 'app_meeting_candidate_events')]
    #[IsGranted('ROLE_CANDIDAT')]
    public function candidateEvents(EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non authentifié'], 401);
        }

        $meetings = $em->getRepository(Meeting::class)->findBy(
            ['candidat' => $user],
            ['startTime' => 'ASC']
        );

        $events = [];
        foreach ($meetings as $meeting) {
            if (!$meeting->getOffre() || !$meeting->getRecruteur()) continue;

            $events[] = [
                'id' => $meeting->getId(),
                'title' => $meeting->getTitle() . ' - ' . $meeting->getOffre()->getEntreprise(),
                'start' => $meeting->getStartTime()->format('Y-m-d\TH:i:s'),
                'end' => $meeting->getEndTime()->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $this->getStatusColor($meeting->getStatus()),
                'extendedProps' => [
                    'entreprise' => $meeting->getOffre()->getEntreprise(),
                    'offre' => $meeting->getOffre()->getNomOffre(),
                    'meetingType' => $meeting->getTitle(),
                    'meetingLink' => $meeting->getMeetingLink() ?? '',
                    'description' => $meeting->getDescription() ?? '',
                    'status' => $meeting->getStatus(),
                    'recruteur' => $meeting->getRecruteur()->getNomEtPrenom(),
                ]
            ];
        }

        return $this->json($events);
    }

    #[Route('/{id}/candidate-details', name: 'app_meeting_candidate_details', methods: ['GET'])]
    #[IsGranted('ROLE_CANDIDAT')]
    public function candidateDetails(Meeting $meeting): JsonResponse
    {
        try {
            $user = $this->getUser();

            $meetingCandidat = $meeting->getCandidat();
            if (!$meetingCandidat || $meetingCandidat !== $user) {
                return $this->json([
                    'error' => 'Accès non autorisé'
                ], 403);
            }

            $meetingData = [
                'id' => $meeting->getId(),
                'title' => $meeting->getTitle() ?? 'Sans titre',
                'startTime' => $meeting->getStartTime() ? $meeting->getStartTime()->format('d/m/Y H:i') : 'Non définie',
                'endTime' => $meeting->getEndTime() ? $meeting->getEndTime()->format('d/m/Y H:i') : 'Non définie',
                'status' => $meeting->getStatus() ?? 'planned',
                'meetingLink' => $meeting->getMeetingLink(),
                'description' => $meeting->getDescription(),
            ];

            $offre = $meeting->getOffre();
            if ($offre) {
                $meetingData['offre'] = [
                    'nomOffre' => $offre->getNomOffre() ?? 'Non spécifié',
                    'entreprise' => $offre->getEntreprise() ?? 'Non spécifié'
                ];
            } else {
                $meetingData['offre'] = [
                    'nomOffre' => 'Non spécifié',
                    'entreprise' => 'Non spécifié'
                ];
            }

            $recruteur = $meeting->getRecruteur();
            if ($recruteur) {
                $meetingData['recruteur'] = [
                    'nomEtPrenom' => $recruteur->getNomEtPrenom() ?? 'Non spécifié',
                    'email' => $recruteur->getEmail() ?? 'Non disponible'
                ];
            } else {
                $meetingData['recruteur'] = [
                    'nomEtPrenom' => 'Non spécifié',
                    'email' => 'Non disponible'
                ];
            }

            return $this->json($meetingData);

        } catch (\Exception $e) {
            $this->logger->error('Erreur candidateDetails: ' . $e->getMessage());
            return $this->json([
                'error' => 'Erreur serveur'
            ], 500);
        }
    }
}