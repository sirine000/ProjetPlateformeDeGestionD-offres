<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(private RouterInterface $router)
    {
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): Response
    {
        // If AJAX request, return JSON with the redirect URL
        if ($request->isXmlHttpRequest() || $request->headers->get('X-Requested-With') === 'XMLHttpRequest') {
            $user = $token->getUser();
            $roles = $user->getRoles();

            if (in_array('ROLE_ADMIN', $roles)) {
                $redirectUrl = $this->router->generate('app_admin_dashboard');
            } elseif (in_array('ROLE_RECRUTEUR', $roles)) {
                $redirectUrl = $this->router->generate('app_recruteur_dashboard');
            } elseif (in_array('ROLE_CANDIDAT', $roles)) {
                $redirectUrl = $this->router->generate('app_candidat_dashboard');
            } else {
                $redirectUrl = $this->router->generate('app_auth_redirect');
            }

            return new JsonResponse([
                'success' => true,
                'redirect' => $redirectUrl,
            ]);
        }

        // Standard request: redirect based on role
        $user = $token->getUser();
        $roles = $user->getRoles();

        if (in_array('ROLE_ADMIN', $roles)) {
            return new \Symfony\Component\HttpFoundation\RedirectResponse($this->router->generate('app_admin_dashboard'));
        } elseif (in_array('ROLE_RECRUTEUR', $roles)) {
            return new \Symfony\Component\HttpFoundation\RedirectResponse($this->router->generate('app_recruteur_dashboard'));
        } elseif (in_array('ROLE_CANDIDAT', $roles)) {
            return new \Symfony\Component\HttpFoundation\RedirectResponse($this->router->generate('app_candidat_dashboard'));
        }

        return new \Symfony\Component\HttpFoundation\RedirectResponse($this->router->generate('app_auth_redirect'));
    }
}
