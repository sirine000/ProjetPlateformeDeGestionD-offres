<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Offre;
use App\Form\OffreType;
use App\Repository\CandidatureRepository;
use App\Repository\OffreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/offre')]
#[IsGranted('ROLE_RECRUTEUR')]
final class OffreController extends AbstractController
{
    #[Route('/', name: 'app_offre_index', methods: ['GET'])]
    public function index(OffreRepository $offreRepository): Response
    {
        $offres = $offreRepository->findBy(['recruteur' => $this->getUser()]);

        return $this->render('offre/index.html.twig', [
            'offres' => $offres,
        ]);
    }

    #[Route('/new', name: 'app_offre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $offre = new Offre();
        $offre->setRecruteur($this->getUser());

        $form = $this->createForm(OffreType::class, $offre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $logoFile = $form->get('logo_file')->getData();
            if ($logoFile instanceof UploadedFile) {
                $this->handleLogoUpload($offre, $logoFile, $slugger);
            }

            $entityManager->persist($offre);
            $entityManager->flush();

            $this->addFlash('success', 'Offre créée avec succès !');
            return $this->redirectToRoute('app_offre_index', [], Response::HTTP_SEE_OTHER);
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash('error', 'Le formulaire contient des erreurs. Vérifiez les champs.');
        }

        return $this->render('offre/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // #[Route('/{id}', name: 'app_offre_show', methods: ['GET'])]
    // public function show(Offre $offre): Response
    // {
    //     if ($offre->getRecruteur() !== $this->getUser()) {
    //         throw $this->createAccessDeniedException('Vous ne pouvez pas accéder à cette offre.');
    //     }

    //     return $this->render('offre/show.html.twig', [
    //         'offre' => $offre,
    //     ]);
    // }
 #[Route('/{id}', name: 'app_offre_show')]
    public function show(Offre $offre, EntityManagerInterface $entityManager): Response
    {
          
   $candidatures = $entityManager->getRepository(Candidature::class)
        ->findBy(
            ['offre' => $offre],
            ['dateCandidature' => 'DESC']
        );
    return $this->render('offre/show.html.twig', [
        'offre' => $offre,
        'candidatures_offre' => $candidatures, // Utilisez 'candidatures_offre' au lieu de 'candidatures'
    ]);
    }

   
    #[Route('/candidature/{id}/repondre', name: 'app_candidature_repondre', methods: ['POST'])]
    public function repondreCandidature(Request $request, int $id, CandidatureRepository $candidatureRepository, EntityManagerInterface $entityManager): Response
    {
        $candidature = $candidatureRepository->find($id);
        
        if (!$candidature) {
            throw $this->createNotFoundException('Candidature non trouvée');
        }

        $status = $request->request->get('status');
        $reponse = $request->request->get('reponse');

        // Mapping des statuts du formulaire vers les statuts de l'entité
        $statusMapping = [
            'en_attente' => 'en_attente',
            'acceptee' => 'acceptee',   // Formulaire -> Entité
            'refusee' => 'refusee'      // Formulaire -> Entité
        ];

        if (!array_key_exists($status, $statusMapping)) {
            $this->addFlash('error', 'Statut invalide');
            return $this->redirectToRoute('app_offre_show', ['id' => $candidature->getOffre()->getId()]);
        }

        // Convertir le statut du formulaire vers le statut de l'entité
        $statusEntity = $statusMapping[$status];

        try {
            // Mise à jour de la candidature
            $candidature->setStatus($statusEntity);
            $candidature->setReponseRecruteur($reponse);

            $entityManager->flush();

            $this->addFlash('success', 'Réponse envoyée avec succès au candidat');

        } catch (\InvalidArgumentException $e) {
            $this->addFlash('error', 'Erreur : ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_offre_show', ['id' => $candidature->getOffre()->getId()]);
    }



 #[Route('/{id}/edit', name: 'app_offre_edit', methods: ['GET', 'POST'])]
public function edit(Request $request, Offre $offre, EntityManagerInterface $entityManager, SluggerInterface $slugger, LoggerInterface $logger): Response
{
    if ($offre->getRecruteur() !== $this->getUser()) {
        throw $this->createAccessDeniedException('Vous ne pouvez pas modifier cette offre.');
    }

    $form = $this->createForm(OffreType::class, $offre);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // Gestion de la suppression du logo
        if ($form->has('remove_logo') && $form->get('remove_logo')->getData()) {
            $this->removeLogoFile($offre);
            $offre->setLogo(null); // Correction ici : null au lieu de 'null'
        }

        // Gestion de l'upload de nouveau logo
        $logoFile = $form->get('logo_file')->getData();
        if ($logoFile instanceof UploadedFile) {
            $this->handleLogoUpload($offre, $logoFile, $slugger);
        }

        $entityManager->flush();
        $this->addFlash('success', 'Offre mise à jour avec succès !');
        return $this->redirectToRoute('app_offre_show', ['id' => $offre->getId()], Response::HTTP_SEE_OTHER);
    } elseif ($form->isSubmitted()) {
        // Meilleur logging des erreurs
        $errors = [];
        foreach ($form->getErrors(true) as $error) {
            $errors[] = $error->getMessage();
        }
        $logger->error('Form errors in offre edit: ', ['errors' => $errors]);
        $this->addFlash('error', 'Le formulaire contient des erreurs. Vérifiez les champs.');
    }

    return $this->render('offre/edit.html.twig', [
        'offre' => $offre,
        'form' => $form->createView(),
    ]);
}
    #[Route('/{id}', name: 'app_offre_delete', methods: ['POST'])]
    public function delete(Request $request, Offre $offre, EntityManagerInterface $entityManager): Response
    {
        if ($offre->getRecruteur() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer cette offre.');
        }

        if ($this->isCsrfTokenValid('delete' . $offre->getId(), $request->request->get('_token'))) {
            $this->removeLogoFile($offre);
            $entityManager->remove($offre);
            $entityManager->flush();

            $this->addFlash('success', 'Offre supprimée avec succès !');
        } else {
            $this->addFlash('error', 'Token CSRF invalide. Impossible de supprimer l\'offre.');
        }

        return $this->redirectToRoute('app_offre_index', [], Response::HTTP_SEE_OTHER);
    }

    private function handleLogoUpload(Offre $offre, UploadedFile $logoFile, SluggerInterface $slugger): void
    {
        $originalFilename = pathinfo($logoFile->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $slugger->slug($originalFilename);
        $newFilename = $safeFilename . '-' . uniqid() . '.' . $logoFile->guessExtension();

        try {
            $logoFile->move(
                $this->getParameter('offre_logo_directory'),
                $newFilename
            );
            $this->removeLogoFile($offre);
            $offre->setLogo($newFilename);
        } catch (FileException $e) {
            $this->addFlash('error', 'Erreur lors de l\'upload du logo : ' . $e->getMessage());
        }
    }

    private function removeLogoFile(Offre $offre): void
    {
        $existingLogo = $offre->getLogo();
        if ($existingLogo && $existingLogo !== '') {
            $logoPath = $this->getParameter('offre_logo_directory') . '/' . $existingLogo;
            if (file_exists($logoPath)) {
                unlink($logoPath);
            }
        }
    }
}