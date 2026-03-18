<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;

class LoginFailureHandler implements AuthenticationFailureHandlerInterface
{
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): Response
    {
        // If AJAX request, return JSON error
        if ($request->isXmlHttpRequest() || $request->headers->get('X-Requested-With') === 'XMLHttpRequest') {
            return new JsonResponse([
                'success' => false,
                'error' => $exception->getMessage() ?: 'Identifiants incorrects.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // Standard request: redirect back to login
        return new \Symfony\Component\HttpFoundation\RedirectResponse('/');
    }
}
