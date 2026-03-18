<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthDispatchController extends AbstractController
{
    #[Route('/auth/redirect', name: 'app_auth_redirect')]
    public function redirectAfterLogin(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $roles = $user->getRoles();

        if (in_array('ROLE_ADMIN', $roles)) {
            return $this->redirectToRoute('app_admin_dashboard');
        } elseif (in_array('ROLE_RECRUTEUR', $roles)) {
            return $this->redirectToRoute('app_recruteur_dashboard');
        } elseif (in_array('ROLE_CANDIDAT', $roles)) {
            return $this->redirectToRoute('app_candidat_dashboard');
        }

        return $this->redirectToRoute('app_login');
    }
}
