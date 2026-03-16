<?php
// src/Security/UserProvider.php

namespace App\Controller;

use App\Entity\Candidat;
use App\Entity\Recruteurs;
use App\Repository\CandidatRepository;
use App\Repository\RecruteursRepository;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class UserProvider implements UserProviderInterface
{

    private $candidatRepository;
    private $recruteursRepository;

    public function __construct(CandidatRepository $candidatRepository, RecruteursRepository $recruteursRepository)
    {
        $this->candidatRepository = $candidatRepository;
        $this->recruteursRepository = $recruteursRepository;
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        // Chercher d'abord parmi les candidats
        $user = $this->candidatRepository->findOneBy(['email' => $identifier]);
        
        // Si pas trouvé, chercher parmi les recruteurs
        if (!$user) {
            $user = $this->recruteursRepository->findOneBy(['email' => $identifier]);
        }

        if (!$user) {
            throw new UserNotFoundException(sprintf('Email "%s" non trouvé.', $identifier));
        }

        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof Candidat && !$user instanceof Recruteurs) {
            throw new UnsupportedUserException(sprintf('Instances de "%s" ne sont pas supportées.', get_class($user)));
        }

        if ($user instanceof Candidat) {
            $refreshedUser = $this->candidatRepository->find($user->getId());
        } else {
            $refreshedUser = $this->recruteursRepository->find($user->getId());
        }

        if (!$refreshedUser) {
            throw new UserNotFoundException(sprintf('Utilisateur avec l\'id %s non trouvé', $user->getId()));
        }

        return $refreshedUser;
    }

    public function supportsClass(string $class): bool
    {
        return Candidat::class === $class || Recruteurs::class === $class;
    }

}