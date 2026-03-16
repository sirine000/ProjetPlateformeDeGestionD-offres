<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Candidat;
use App\Entity\Offre;
use App\Form\Candidature1Type;
use App\Repository\OffreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class candidatureController extends AbstractController
{
    // #[Route('/candidatures/new', name: 'app_candidatures_new', methods: ['GET', 'POST'])]
    // public function new(Request $request, EntityManagerInterface $entityManager, OffreRepository $offreRepository): Response
    // {
    //     $candidature = new Candidature();
        
    //     // Récupérer l'ID de l'offre depuis la requête
    //     $offreId = $request->query->get('offre_id');
    //     $offre = null;
        
    //     if ($offreId) {
    //         $offre = $offreRepository->find($offreId);
    //         if ($offre) {
    //             $candidature->setOffre($offre);
    //         }
    //     }
        
    //     // Récupérer l'utilisateur connecté et trouver le candidat associé
    //     $user = $this->getUser();
    //     $candidat = $this->getCandidatFromUser($user, $entityManager);
        
    //     if ($candidat) {
    //         $candidature->setCandidat($candidat);
    //     }
        
    //     $form = $this->createForm(Candidature1Type::class, $candidature);
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {
    //         // Définir les valeurs automatiques
    //         $candidature->setDateCandidature(new \DateTime());
    //         $candidature->setStatus('en_attente'); // Statut par défaut
    //         $candidature->setReponseRecruteur(null); // Réponse vide au début
            
    //         $entityManager->persist($candidature);
    //         $entityManager->flush();

    //         $this->addFlash('success', 'Votre candidature a été soumise avec succès!');
    //         return $this->redirectToRoute('app_offress', [], Response::HTTP_SEE_OTHER);
    //     }

    //     return $this->render('front/accueil/listeOffre.html.twig', [
    //         'candidature' => $candidature,
    //         'form' => $form,
    //         'offre' => $offre,
    //         'candidat' => $candidat,
    //     ]);
    // }

    // /**
    //  * Méthode utilitaire pour récupérer le candidat à partir de l'utilisateur connecté
    //  */
    // private function getCandidatFromUser($user, EntityManagerInterface $entityManager): ?Candidat
    // {
    //     if (!$user) {
    //         return null;
    //     }
        
    //     // Si l'utilisateur est déjà une instance de Candidat
    //     if ($user instanceof Candidat) {
    //         return $user;
    //     }
        
    //     // Si l'utilisateur a une relation directe avec Candidat
    //     if (method_exists($user, 'getCandidat')) {
    //         return $user->getCandidat();
    //     }
        
    //     // Si l'utilisateur a un ID de candidat
    //     if (method_exists($user, 'getCandidatId')) {
    //         $candidatId = $user->getCandidatId();
    //         return $entityManager->getRepository(Candidat::class)->find($candidatId);
    //     }
        
    //     // Si l'utilisateur a une propriété candidat
    //     if (property_exists($user, 'candidat')) {
    //         return $user->candidat;
    //     }
        
    //     // Recherche par email comme fallback
    //     if (method_exists($user, 'getEmail')) {
    //         return $entityManager->getRepository(Candidat::class)->findOneBy(['email' => $user->getEmail()]);
    //     }
        
    //     return null;
    // }

    // /**
    //  * Méthode pour debuguer la structure de l'utilisateur (optionnelle)
    //  */
    // private function debugUser($user): array
    // {
    //     if (!$user) {
    //         return ['error' => 'Aucun utilisateur connecté'];
    //     }
        
    //     return [
    //         'class' => get_class($user),
    //         'methods' => get_class_methods($user),
    //         'email' => method_exists($user, 'getEmail') ? $user->getEmail() : 'N/A',
    //         'id' => method_exists($user, 'getId') ? $user->getId() : 'N/A',
    //     ];
    // }
}