<?php

namespace App\Controller;

use App\Entity\Candidat;
use App\Entity\Candidature;
use App\Form\Candidature1Type;
use App\Repository\CandidatRepository;
use App\Repository\CandidatureRepository;
use App\Repository\OffreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;


#[Route('/Candidature')]
final class CandidaturesController extends AbstractController
{
    #[Route('/candidatures', name: 'app_candidatures_index', methods: ['GET'])]
    public function index(CandidatureRepository $candidatureRepository): Response
    {
        return $this->render('candidatures/index.html.twig', [
            'candidature' => $candidatureRepository->findAll(),
        ]);
    }

    #[Route('/candidatures/new', name: 'app_candidatures_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, OffreRepository $offreRepository, SluggerInterface $slugger): Response
    {
        // Vérifier que l'utilisateur est connecté
        $user = $this->getUser();
        if (!$user) {
            if ($request->isXmlHttpRequest()) {
                return new JsonResponse(['success' => false, 'message' => 'Vous devez être connecté pour postuler.'], 401);
            }
            $this->addFlash('error', 'Vous devez être connecté pour postuler.');
            return $this->redirectToRoute('app_login');
        }

        $candidature = new Candidature();
        
        // Récupérer l'ID de l'offre depuis la requête
        $offreId = $request->request->get('offre_id') ?? $request->query->get('offre_id');
        $offre = null;
        
        if ($offreId) {
            $offre = $offreRepository->find($offreId);
            if ($offre) {
                $candidature->setOffre($offre);
            } else {
                if ($request->isXmlHttpRequest()) {
                    return new JsonResponse(['success' => false, 'message' => 'Offre non trouvée.'], 404);
                }
                $this->addFlash('error', 'Offre non trouvée.');
                return $this->redirectToRoute('app_offres');
            }
        }
        
        // Récupérer le candidat
        $candidat = $this->getCandidatFromUser($user, $entityManager);
        
        if (!$candidat) {
            if ($request->isXmlHttpRequest()) {
                return new JsonResponse(['success' => false, 'message' => 'Profil candidat non trouvé.'], 404);
            }
            $this->addFlash('error', 'Profil candidat non trouvé. Veuillez compléter votre profil.');
            return $this->redirectToRoute('app_offres');
        }
        
        $candidature->setCandidat($candidat);
        
        $form = $this->createForm(Candidature1Type::class, $candidature);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // Gestion du fichier PDF
                $pdfFile = $form->get('cheminPdf')->getData();
                
                if ($pdfFile) {
                    // Validation du type de fichier
                    if ($pdfFile->getMimeType() !== 'application/pdf') {
                        throw new \Exception('Le fichier doit être au format PDF.');
                    }
                    
                    // Validation de la taille (2MB max)
                    if ($pdfFile->getSize() > 2 * 1024 * 1024) {
                        throw new \Exception('Le fichier est trop volumineux. Taille maximale: 2MB.');
                    }
                    
                    // Génération d'un nom de fichier unique
                    $originalFilename = pathinfo($pdfFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$pdfFile->guessExtension();
                    
                    // Déplacement du fichier vers le répertoire de stockage
                    $pdfFile->move(
                        $this->getParameter('pdf_directory'),
                        $newFilename
                    );
                    
                    // Sauvegarde du nom du fichier dans l'entité
                    $candidature->setCheminPdf($newFilename);
                }
                
                // Définir les valeurs automatiques
                $candidature->setDateCandidature(new \DateTime());
                $candidature->setStatus('en_attente');
                $candidature->setReponseRecruteur(null);
                
                $entityManager->persist($candidature);
                $entityManager->flush();

                // Si c'est une requête AJAX (depuis le popup), retourner JSON
                if ($request->isXmlHttpRequest()) {
                    return new JsonResponse([
                        'success' => true,
                        'message' => 'Votre candidature a été soumise avec succès!',
                        'candidature_id' => $candidature->getId()
                    ]);
                }

                $this->addFlash('success', 'Votre candidature a été soumise avec succès!');
                return $this->redirectToRoute('app_offres', [], Response::HTTP_SEE_OTHER);

            } catch (\Exception $e) {
                // Gestion des erreurs de fichier
                if ($request->isXmlHttpRequest()) {
                    return new JsonResponse([
                        'success' => false,
                        'message' => $e->getMessage()
                    ], 400);
                }
                
                $this->addFlash('error', $e->getMessage());
            }
        }

        // Si c'est une requête AJAX avec erreurs
        if ($request->isXmlHttpRequest() && $form->isSubmitted()) {
            $errors = [];
            foreach ($form->getErrors(true) as $error) {
                $errors[] = $error->getMessage();
            }
            return new JsonResponse([
                'success' => false,
                'message' => 'Erreur dans le formulaire',
                'errors' => $errors
            ], 400);
        }

        // Pour les requêtes normales GET (page séparée)
        return $this->render('candidatures/new.html.twig', [
            'candidature' => $candidature,
            'form' => $form,
            'offre' => $offre,
            'candidat' => $candidat,
        ]);
    }

#[Route('/candidatures/show/{id}', name: 'app_candidatures_show', methods: ['GET'])]
public function show(int $id, CandidatureRepository $candidatureRepository): Response
{
    $candidature = $candidatureRepository->find($id);
    
    if (!$candidature) {
        throw $this->createNotFoundException('Candidature non trouvée');
    }

    // Pass candidatures_offre for the candidates list section
    $candidatures_offre = $candidatureRepository->findBy(['offre' => $candidature->getOffre()]);

    return $this->render('candidatures/show.html.twig', [
        'candidature' => $candidature,
        'candidatures_offre' => $candidatures_offre,
    ]);
}

   
    #[Route('/candidatures/edit/{id}', name: 'app_candidatures_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id, EntityManagerInterface $entityManager, CandidatureRepository $candidatureRepository, SluggerInterface $slugger): Response
    {
        $candidature = $candidatureRepository->find($id);
        
        if (!$candidature) {
            throw $this->createNotFoundException('Candidature non trouvée');
        }

        // Sauvegarde de l'ancien fichier PDF
        $oldPdf = $candidature->getCheminPdf();

        $form = $this->createForm(Candidature1Type::class, $candidature);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion du nouveau fichier PDF
            $pdfFile = $form->get('cheminPdf')->getData();
            
            if ($pdfFile) {
                // Validation du type de fichier
                if ($pdfFile->getMimeType() !== 'application/pdf') {
                    $this->addFlash('error', 'Le fichier doit être au format PDF.');
                    return $this->redirectToRoute('app_candidatures_edit', ['id' => $id]);
                }
                
                // Validation de la taille (2MB max)
                if ($pdfFile->getSize() > 2 * 1024 * 1024) {
                    $this->addFlash('error', 'Le fichier est trop volumineux. Taille maximale: 2MB.');
                    return $this->redirectToRoute('app_candidatures_edit', ['id' => $id]);
                }
                
                // Génération d'un nom de fichier unique
                $originalFilename = pathinfo($pdfFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$pdfFile->guessExtension();
                
                // Déplacement du fichier vers le répertoire de stockage
                $pdfFile->move(
                    $this->getParameter('pdf_directory'),
                    $newFilename
                );
                
                // Supprimer l'ancien fichier s'il existe
                if ($oldPdf) {
                    $oldFilePath = $this->getParameter('pdf_directory') . '/' . $oldPdf;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                
                // Sauvegarde du nouveau nom de fichier
                $candidature->setCheminPdf($newFilename);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Candidature mise à jour avec succès!');
            return $this->redirectToRoute('app_candidatures_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('candidatures/edit.html.twig', [
            'candidature' => $candidature,
            'form' => $form,
        ]);
    }

    #[Route('/candidatures/delete/{id}', name: 'app_candidatures_delete', methods: ['POST'])]
    public function delete(Request $request, int $id, EntityManagerInterface $entityManager, CandidatureRepository $candidatureRepository): Response
    {
        $candidature = $candidatureRepository->find($id);
        
        if (!$candidature) {
            throw $this->createNotFoundException('Candidature non trouvée');
        }

        if ($this->isCsrfTokenValid('delete'.$candidature->getId(), $request->getPayload()->getString('_token'))) {
            // Supprimer le fichier PDF associé
            $pdfFilename = $candidature->getCheminPdf();
            if ($pdfFilename) {
                $pdfPath = $this->getParameter('pdf_directory') . '/' . $pdfFilename;
                if (file_exists($pdfPath)) {
                    unlink($pdfPath);
                }
            }
            
            $entityManager->remove($candidature);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_candidatures_index', [], Response::HTTP_SEE_OTHER);
    }

    /**
     * Télécharger le PDF d'une candidature
     */
    #[Route('/candidatures/download-pdf/{id}', name: 'app_candidatures_download_pdf', methods: ['GET'])]
    public function downloadPdf(int $id, CandidatureRepository $candidatureRepository): Response
    {
        $candidature = $candidatureRepository->find($id);
        
        if (!$candidature) {
            throw $this->createNotFoundException('Candidature non trouvée');
        }

        $pdfFilename = $candidature->getCheminPdf();
        if (!$pdfFilename) {
            throw $this->createNotFoundException('Fichier PDF non trouvé');
        }

        $pdfPath = $this->getParameter('pdf_directory') . '/' . $pdfFilename;
        
        if (!file_exists($pdfPath)) {
            throw $this->createNotFoundException('Fichier PDF non trouvé sur le serveur');
        }

return $this->file($pdfPath, $pdfFilename, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }

    /**
     * Méthode utilitaire pour récupérer le candidat à partir de l'utilisateur connecté
     */
    private function getCandidatFromUser($user, EntityManagerInterface $entityManager): ?Candidat
    {
        if (!$user) {
            return null;
        }
        
        // Si l'utilisateur est déjà une instance de Candidat
        if ($user instanceof Candidat) {
            return $user;
        }
        
        // Si l'utilisateur a une relation directe avec Candidat
        if (method_exists($user, 'getCandidat')) {
            return $user->getCandidat();
        }
        
        // Si l'utilisateur a un ID de candidat
        if (method_exists($user, 'getCandidatId')) {
            $candidatId = $user->getCandidatId();
            return $entityManager->getRepository(Candidat::class)->find($candidatId);
        }
        
        // Si l'utilisateur a une propriété candidat
        if (property_exists($user, 'candidat')) {
            return $user->candidat;
        }
        
        // Recherche par email comme fallback
        if (method_exists($user, 'getEmail')) {
            return $entityManager->getRepository(Candidat::class)->findOneBy(['email' => $user->getEmail()]);
        }
        
        return null;
    }


      #[Route('/', name: 'app_mes_candidatures', methods: ['GET'])]
    public function mesCandidatures(CandidatureRepository $candidatureRepository): Response
    {
        // Récupérer l'utilisateur connecté
        $user = $this->getUser();
        
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Récupérer uniquement les candidatures de l'utilisateur connecté
        $candidatures = $candidatureRepository->findBy(
            ['candidat' => $user],
            ['dateCandidature' => 'DESC']
        );

        return $this->render('candidatures/CandidatureCandidat.html.twig', [
            'candidatures' => $candidatures,
        ]);
    }

        #[Route('/mes-candidatures', name: 'app_mes_candidatures')]
  
    public function mesCandidaturess(CandidatureRepository $candidatureRepository): Response
    {
        // Récupérer l'utilisateur connecté
        $user = $this->getUser();
        
        // Récupérer uniquement les candidatures de l'utilisateur connecté
        $candidatures = $candidatureRepository->findBy(
            ['candidat' => $user],
            ['dateCandidature' => 'DESC']
        );

        return $this->render('candidatures/CandidatureCandidat.html.twig', [
            'candidatures' => $candidatures,
        ]);
    }
}