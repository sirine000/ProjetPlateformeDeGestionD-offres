<?php

namespace App\Controller\frontController;

use App\Entity\Candidat;
use App\Entity\Recruteurs;
use App\Form\InscriptionType;
use App\Repository\OffreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Psr\Log\LoggerInterface;

final class AccueilController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher;
    private LoggerInterface $logger;

    public function __construct(
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        LoggerInterface $logger
    ) {
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
        $this->logger = $logger;
    }

    #[Route('/accueil', name: 'app_accueil', methods: ['GET', 'POST'])]
    public function index(Request $request, OffreRepository $offreRepository, AuthenticationUtils $authenticationUtils): Response
    {
        // Créer le formulaire avec les données par défaut
        $form = $this->createForm(InscriptionType::class);
        $form->handleRequest($request);

        // Gestion de la soumission du formulaire (non-AJAX)
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            
            try {
                // Validation des données requises
                $requiredFields = ['role', 'nomEtPrenom', 'email', 'password', 'confirmPassword'];
                foreach ($requiredFields as $field) {
                    if (empty($data[$field])) {
                        $this->addFlash('error', "Le champ $field est requis");
                        return $this->redirectToRoute('app_accueil');
                    }
                }

                // Vérification de la confirmation du mot de passe
                if ($data['password'] !== $data['confirmPassword']) {
                    $this->addFlash('error', 'Les mots de passe ne correspondent pas');
                    return $this->redirectToRoute('app_accueil');
                }

                // Vérifier si l'email existe déjà
                $existingUser = $this->entityManager->getRepository(Candidat::class)->findOneBy(['email' => $data['email']]);
                if (!$existingUser) {
                    $existingUser = $this->entityManager->getRepository(Recruteurs::class)->findOneBy(['email' => $data['email']]);
                }

                if ($existingUser) {
                    $this->addFlash('error', 'Cette adresse email est déjà utilisée');
                    return $this->redirectToRoute('app_accueil');
                }

                // Créer l'utilisateur selon le rôle
                if ($data['role'] === 'candidate') {
                    $user = $this->createCandidat($data);
                } else {
                    $user = $this->createRecruteur($data);
                }

                // Hasher le mot de passe
                $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
                $user->setPassword($hashedPassword);

                // Persister l'utilisateur
                $this->entityManager->persist($user);
                $this->entityManager->flush();

                $this->addFlash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
                return $this->redirectToRoute('app_accueil');

            } catch (\Exception $e) {
                $this->logger->error('Erreur lors de l\'inscription: ' . $e->getMessage());
                $this->addFlash('error', 'Une erreur est survenue lors de l\'inscription');
                return $this->redirectToRoute('app_accueil');
            }
        }

        // Affichage normal de la page
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('front/accueil/index.html.twig', [
            'form' => $form->createView(),
            'role' => 'candidate',
            'offres' => $offreRepository->findBy([], ['id' => 'DESC'], 5),
            'error' => $error,
            'last_username' => $lastUsername,
        ]);
    }

    #[Route('/inscription', name: 'app_inscription', methods: ['POST'])]
    public function inscription(Request $request): JsonResponse
    {
        $this->logger->info('=== INSCRIPTION REQUEST ===');
        
        // Récupérer les données (soit JSON, soit POST direct pour les fichiers)
        $data = $request->request->all();
        if (empty($data)) {
            $data = json_decode($request->getContent(), true) ?? [];
        }
        
        $this->logger->info('Données reçues: ' . json_encode($data));

        try {
            // Validation des données requises
            $requiredFields = ['role', 'nomEtPrenom', 'email', 'password', 'confirmPassword'];
            foreach ($requiredFields as $field) {
                if (empty($data[$field])) {
                    return new JsonResponse([
                        'success' => false,
                        'message' => "Le champ $field est requis"
                    ], 400);
                }
            }

            // Vérification de l'email
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Adresse email invalide'
                ], 400);
            }

            // Vérification de la confirmation du mot de passe
            if ($data['password'] !== $data['confirmPassword']) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Les mots de passe ne correspondent pas'
                ], 400);
            }

            // Vérification de la longueur du mot de passe
            if (strlen($data['password']) < 6) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Le mot de passe doit contenir au moins 6 caractères'
                ], 400);
            }

            // Vérifier si l'email existe déjà
            $existingUser = $this->entityManager->getRepository(Candidat::class)->findOneBy(['email' => $data['email']]);
            if (!$existingUser) {
                $existingUser = $this->entityManager->getRepository(Recruteurs::class)->findOneBy(['email' => $data['email']]);
            }

            if ($existingUser) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Cette adresse email est déjà utilisée'
                ], 400);
            }

            // Créer l'utilisateur selon le rôle
            if ($data['role'] === 'candidate') {
                $user = $this->createCandidat($data);
            } else {
                $user = $this->createRecruteur($data);
                
                // Gestion du téléchargement du logo
                $logoFile = $request->files->get('logoEntreprise');
                if ($logoFile) {
                    $newFilename = uniqid().'.'.$logoFile->guessExtension();
                    try {
                        $logoFile->move(
                            $this->getParameter('kernel.project_dir').'/public/Uploads/logos',
                            $newFilename
                        );
                        $user->setLogoEntreprise($newFilename);
                    } catch (\Exception $e) {
                        $this->logger->error('Erreur upload logo: ' . $e->getMessage());
                    }
                }
            }

            // Hasher le mot de passe
            $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
            $user->setPassword($hashedPassword);

            // Persister l'utilisateur
            $this->entityManager->persist($user);
            $this->entityManager->flush();

            $this->logger->info('Utilisateur créé avec succès: ' . $user->getEmail());

            return new JsonResponse([
                'success' => true,
                'message' => 'Inscription réussie ! Vous pouvez maintenant vous connecter.',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'role' => $data['role']
                ]
            ]);

        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de l\'inscription: ' . $e->getMessage());
            
            return new JsonResponse([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'inscription: ' . $e->getMessage()
            ], 500);
        }
    }

    private function createCandidat(array $data): Candidat
    {
        $candidat = new Candidat();
        $candidat->setNomEtPrenom($data['nomEtPrenom']);
        $candidat->setEmail($data['email']);
        
        if (!empty($data['dateDeNaissance'])) {
            $candidat->setDateDeNaissance(new \DateTime($data['dateDeNaissance']));
        }
        
     

        // Définir des valeurs par défaut pour les rôles
        $candidat->setRoles(['ROLE_CANDIDAT']);

        return $candidat;
    }

    private function createRecruteur(array $data): Recruteurs
    {
        $recruteur = new Recruteurs();
        $recruteur->setNomEtPrenom($data['nomEtPrenom']);
        $recruteur->setEmail($data['email']);
        $recruteur->setNomEntreprise($data['nomEntreprise']);
        $recruteur->setAdresse($data['adresse']);
        // $recruteur->setSecteurActivite($data['secteurActivite']);
        $recruteur->setDescriptionEntreprise($data['descriptionEntreprise']);

        // Gestion du logo
        if (isset($data['logoEntreprise']) && !empty($data['logoEntreprise'])) {
            // Ici vous devrez gérer l'upload du fichier
            // Pour l'instant, on stocke juste le nom du fichier
            $recruteur->setLogoEntreprise($data['logoEntreprise']);
        }

        // Définir des valeurs par défaut pour les rôles
        $recruteur->setRoles(['ROLE_RECRUTEUR']);

        return $recruteur;
    }

    #[Route('/offres', name: 'app_offres', methods: ['GET'])]
    public function offres(Request $request, OffreRepository $offreRepository, AuthenticationUtils $authenticationUtils): Response
    {
        $form = $this->createForm(InscriptionType::class);

        $page = $request->query->getInt('page', 1);
        $poste = $request->query->get('poste');
        $salaireMin = $request->query->get('salaire_min') ? (float)$request->query->get('salaire_min') : null;
        $salaireMax = $request->query->get('salaire_max') ? (float)$request->query->get('salaire_max') : null;
        $pays = $request->query->get('pays');

        $paginator = $offreRepository->findByFilters($poste, $salaireMin, $salaireMax, $pays, $page, 10);
        $offres = iterator_to_array($paginator);
        $hasMore = count($offres) === 10;

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('front/accueil/listeOffre.html.twig', [
            'form' => $form->createView(),
            'role' => 'candidate',
            'offres' => $offres,
            'hasMore' => $hasMore,
            'currentPage' => $page,
            'error' => $error,
            'last_username' => $lastUsername,
        ]);
    }
}