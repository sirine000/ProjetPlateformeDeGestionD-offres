<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Cv;
use App\Form\Cv1Type;
use App\Repository\CandidatRepository;
use App\Repository\CandidatureRepository;
use App\Repository\CvRepository;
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

#[Route('/cv')]
#[IsGranted('ROLE_CANDIDAT')]
final class CvController extends AbstractController
{
    
#[Route(name: 'app_cv_index', methods: ['GET'])]
    public function index(CvRepository $cvRepository): Response
    {
        $cv = $cvRepository->findOneBy(['candidat' => $this->getUser()]);

        if ($cv) {
            return $this->redirectToRoute('app_cv_show', ['id' => $cv->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_cv_new', [], Response::HTTP_SEE_OTHER);
    }

#[Route('/new', name: 'app_cv_new', methods: ['GET', 'POST'])]
public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger, CvRepository $cvRepository): Response
{
    // Vérifier si un CV existe déjà
    $existingCv = $cvRepository->findOneBy(['candidat' => $this->getUser()]);
    if ($existingCv) {
        $this->addFlash('error', 'Vous avez déjà un CV. Vous pouvez le modifier.');
        return $this->redirectToRoute('app_cv_edit', ['id' => $existingCv->getId()], Response::HTTP_SEE_OTHER);
    }

    $cv = new Cv();
    $cv->setCandidat($this->getUser()); // Lier le CV à l'utilisateur connecté

    $form = $this->createForm(Cv1Type::class, $cv);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $photoFile = $form->get('photoFile')->getData();
        if ($photoFile instanceof UploadedFile) {
            $this->handlePhotoUpload($cv, $photoFile, $slugger);
        }

        $entityManager->persist($cv);
        $entityManager->flush();

        $this->addFlash('success', 'CV créé avec succès !');
        return $this->redirectToRoute('app_cv_show', ['id' => $cv->getId()], Response::HTTP_SEE_OTHER);
    }

    if ($form->isSubmitted() && !$form->isValid()) {
        $this->addFlash('error', 'Le formulaire contient des erreurs. Vérifiez les champs.');
    }

    return $this->render('cv/new.html.twig', [
        'cv' => null, // Passer null pour éviter l'erreur dans baseCandidat.html.twig
        'form' => $form->createView(),
    ]);
}

    #[Route('/cv/{id}', name: 'app_cv_show')]
    public function show(Cv $cv, CandidatureRepository $candidatureRepository): Response
    {
        // Récupérer toutes les candidatures simplement
        $candidatures_offre = $candidatureRepository->findAll();

        return $this->render('cv/show.html.twig', [
            'cv' => $cv,
            'candidatures_offre' => $candidatures_offre,
        ]);
    }
     #[Route('/mon-cv', name: 'app_mon_cv')]
    public function monCv(CvRepository $cvRepository, CandidatureRepository $candidatureRepository): Response
    {
        $user = $this->getUser();
        
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $cv = $cvRepository->findOneBy(['candidat' => $user]);
        
        // Récupérer les candidatures de l'utilisateur
        $candidatures = $candidatureRepository->findBy(['candidat' => $user], ['dateCandidature' => 'DESC']);

        return $this->render('cv/show.html.twig', [
            'cv' => $cv,
            'candidatures_offre' => $candidatures,
        ]);
    }

#[Route('/{id}/edit', name: 'app_cv_edit', methods: ['GET', 'POST'])]
public function edit(Request $request, Cv $cv, EntityManagerInterface $entityManager, SluggerInterface $slugger, LoggerInterface $logger): Response
{
    if ($cv->getCandidat() !== $this->getUser()) {
        throw $this->createAccessDeniedException('Vous ne pouvez pas modifier ce CV.');
    }

    $form = $this->createForm(Cv1Type::class, $cv);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $photoFile = $form->get('photoFile')->getData();
        if ($photoFile instanceof UploadedFile) {
            $this->handlePhotoUpload($cv, $photoFile, $slugger);
        }

        if ($form->has('removePhoto') && $form->get('removePhoto')->getData()) {
            $this->removePhotoFile($cv);
        }

        $entityManager->flush();
        $this->addFlash('success', 'CV mis à jour avec succès !');
        return $this->redirectToRoute('app_cv_show', ['id' => $cv->getId()], Response::HTTP_SEE_OTHER);
    } elseif ($form->isSubmitted()) {
        $errors = [];
        foreach ($form->getErrors(true) as $error) {
            $errors[] = $error->getMessage();
        }
        $logger->error('Form errors: ', $errors);
        $this->addFlash('error', 'Le formulaire contient des erreurs : ' . implode(', ', $errors));
    }

    return $this->render('cv/edit.html.twig', [
        'cv' => $cv,
        'form' => $form->createView(),
                    'user' => $this->getUser(),

    ]);
}

    #[Route('/{id}', name: 'app_cv_delete', methods: ['POST'])]
    public function delete(Request $request, Cv $cv, EntityManagerInterface $entityManager): Response
    {
        if ($cv->getCandidat() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer ce CV.');
        }

        if ($this->isCsrfTokenValid('delete' . $cv->getId(), $request->request->get('_token'))) {
            $this->removePhotoFile($cv);
            $entityManager->remove($cv);
            $entityManager->flush();

            $this->addFlash('success', 'CV supprimé avec succès !');
        } else {
            $this->addFlash('error', 'Token CSRF invalide. Impossible de supprimer le CV.');
        }

        return $this->redirectToRoute('app_cv_new', [], Response::HTTP_SEE_OTHER);
    }

    private function handlePhotoUpload(Cv $cv, UploadedFile $photoFile, SluggerInterface $slugger): void
    {
        $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $slugger->slug($originalFilename);
        $newFilename = $safeFilename . '-' . uniqid() . '.' . $photoFile->guessExtension();

        try {
            $photoFile->move(
                $this->getParameter('cv_photo_directory'),
                $newFilename
            );
            $this->removePhotoFile($cv);
            $cv->setPhoto($newFilename);
        } catch (FileException $e) {
            $this->addFlash('error', 'Erreur lors de l\'upload de la photo : ' . $e->getMessage());
        }
    }

    private function removePhotoFile(Cv $cv): void
    {
        if ($cv->getPhoto()) {
            $photoPath = $this->getParameter('cv_photo_directory') . '/' . $cv->getPhoto();
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
            $cv->setPhoto(null);
        }
    }
}