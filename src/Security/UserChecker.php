<?php

namespace App\Security;

use App\Entity\User;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class UserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
        error_log("[UserChecker] Checking user: " . $user->getUserIdentifier());
        if (!$user instanceof User) {
            return;
        }

        if (!$user->isIsActive()) {
            error_log("[UserChecker] User is NOT active: " . $user->getUserIdentifier());
            throw new CustomUserMessageAuthenticationException('Votre compte a été désactivé par un administrateur.');
        }
    }

    public function checkPostAuth(UserInterface $user): void
    {
        // No post-auth check needed for now
    }
}
