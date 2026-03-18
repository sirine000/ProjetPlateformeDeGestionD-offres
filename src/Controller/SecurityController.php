<?php
// src/Controller/SecurityController.php

namespace App\Controller;

use App\Entity\Candidat;
use App\Entity\Recruteurs;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Psr\Log\LoggerInterface;

class SecurityController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher;
    private LoggerInterface $logger;
    private MailerInterface $mailer;

    public function __construct(
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        LoggerInterface $logger,
        MailerInterface $mailer
    ) {
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
        $this->logger = $logger;
        $this->mailer = $mailer;
    }

    /**
     * Traitement de la demande de réinitialisation - VERSION DEBUG
     */



     #[Route('/test-email', name: 'test_email')]
    public function testEmail(MailerInterface $mailer, LoggerInterface $logger): Response
    {
        try {
            $logger->info('🧪 Début du test email');
            
            $email = (new Email())
                ->from('noreply@prolink.tn')
                ->to('test@example.com') // L'email de destination n'a pas d'importance avec Mailtrap
                ->subject('Test Email ProLink')
                ->html('<h1>✅ Email de test</h1><p>Si vous recevez ceci, votre configuration SMTP fonctionne !</p>')
                ->text('Email de test - Si vous recevez ceci, votre configuration SMTP fonctionne !');
            
            $mailer->send($email);
            
            $logger->info('✅ Email envoyé avec succès');
            
            return new Response('
                <html>
                <body style="font-family: Arial; padding: 40px; text-align: center;">
                    <h1 style="color: green;">✅ Email envoyé avec succès !</h1>
                    <p>Vérifiez votre inbox Mailtrap : <a href="https://mailtrap.io/inboxes" target="_blank">https://mailtrap.io/inboxes</a></p>
                    <hr style="margin: 30px 0;">
                    <h2>Configuration actuelle:</h2>
                    <pre style="background: #f5f5f5; padding: 15px; text-align: left; display: inline-block;">
MAILER_DSN: ' . $_ENV['MAILER_DSN'] . '
Environment: ' . $this->getParameter('kernel.environment') . '
                    </pre>
                </body>
                </html>
            ');
            
        } catch (\Exception $e) {
            $logger->error('❌ Erreur email: ' . $e->getMessage());
            
            return new Response('
                <html>
                <body style="font-family: Arial; padding: 40px; text-align: center;">
                    <h1 style="color: red;">❌ Erreur lors de l\'envoi</h1>
                    <div style="background: #fff3cd; padding: 20px; border-left: 4px solid #ffc107; text-align: left; max-width: 800px; margin: 20px auto;">
                        <strong>Message d\'erreur:</strong><br>
                        <code>' . htmlspecialchars($e->getMessage()) . '</code>
                    </div>
                    <h3>Vérifications à faire:</h3>
                    <ol style="text-align: left; max-width: 600px; margin: 20px auto;">
                        <li>Le MAILER_DSN dans .env contient le password COMPLET</li>
                        <li>Vous avez vidé le cache: <code>php bin/console cache:clear</code></li>
                        <li>Les identifiants Mailtrap sont corrects</li>
                        <li>Votre firewall n\'est pas bloqué le port 2525</li>
                    </ol>
                </body>
                </html>
            ', 500);
        }
    }
    
    #[Route('/forgot-password', name: 'app_forgot_password_request', methods: ['POST'])]
    public function forgotPasswordRequest(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            $emailInput = $data['email'] ?? null;
            
            $this->logger->info('🔐 ===== DÉBUT DEMANDE RÉINITIALISATION =====');
            $this->logger->info('📧 Email reçu: ' . ($emailInput ?? 'NULL'));
            $this->logger->info('🔧 MAILER_DSN: ' . ($_ENV['MAILER_DSN'] ?? 'NON CONFIGURÉ'));

            // Validation de l'email
            if (!$emailInput) {
                $this->logger->warning('❌ Email vide');
                return new JsonResponse([
                    'success' => false,
                    'message' => 'L\'email est requis'
                ], 400);
            }

            if (!filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
                $this->logger->warning('❌ Email invalide: ' . $emailInput);
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Format d\'email invalide'
                ], 400);
            }

            // DÉTECTION AUTOMATIQUE DU RÔLE
            $user = null;
            $role = null;

            // Chercher d'abord dans Candidat
            $this->logger->info('🔍 Recherche dans Candidat...');
            $user = $this->entityManager->getRepository(Candidat::class)->findOneBy(['email' => $emailInput]);
            if ($user) {
                $role = 'candidate';
                $this->logger->info('✅ Candidat trouvé: ' . $user->getEmail());
            }

            // Si pas trouvé, chercher dans Recruteur
            if (!$user) {
                $this->logger->info('🔍 Recherche dans Recruteur...');
                $user = $this->entityManager->getRepository(Recruteurs::class)->findOneBy(['email' => $emailInput]);
                if ($user) {
                    $role = 'recruiter';
                    $this->logger->info('✅ Recruteur trouvé: ' . $user->getEmail());
                }
            }

            // Si utilisateur non trouvé
            if (!$user) {
                $this->logger->warning('❌ AUCUN UTILISATEUR TROUVÉ pour: ' . $emailInput);
                return new JsonResponse([
                    'success' => true,
                    'message' => 'Si cet email existe, vous recevrez un lien de réinitialisation.',
                    'debug' => 'Utilisateur non trouvé en base de données'
                ]);
            }

            // Génération du token
            $resetToken = Uuid::v4()->toString();
            $this->logger->info('🔑 Token généré: ' . substr($resetToken, 0, 10) . '...');
            
            $user->setResetToken($resetToken);
            $user->setResetTokenExpiresAt(new \DateTimeImmutable('+1 hour'));

            // Sauvegarder en base de données
            $this->entityManager->flush();
            $this->logger->info('✅ Token sauvegardé en BDD');

            // Génération de l'URL
            $resetUrl = $this->generateUrl('app_reset_password_page', [
                'token' => $resetToken
            ], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL);
            
            $this->logger->info('🔗 URL générée: ' . $resetUrl);

            // Envoi de l'email - AVEC DEBUG COMPLET
            $this->logger->info('📧 ===== TENTATIVE ENVOI EMAIL =====');
            $this->logger->info('📧 Destinataire: ' . $user->getEmail());
            $this->logger->info('📧 Nom: ' . $user->getNomEtPrenom());
            
            try {
                $email = (new Email())
                    ->from('sirine.meteoui@gmail.com')
                    ->to($user->getEmail())
                    ->subject('🔐 Réinitialisation de votre mot de passe - ProLink')
                    ->html($this->createResetEmailTemplate($user->getNomEtPrenom(), $resetUrl, $role))
                    ->text("Bonjour {$user->getNomEtPrenom()},\n\nCliquez sur ce lien pour réinitialiser votre mot de passe: {$resetUrl}\n\nCe lien est valide pendant 1 heure.");

                $this->logger->info('📧 Email object créé');
                $this->logger->info('📧 From: noreply@prolink.tn');
                $this->logger->info('📧 To: ' . $user->getEmail());
                $this->logger->info('📧 Subject: 🔐 Réinitialisation de votre mot de passe - ProLink');

                // ENVOI
                $this->logger->info('📧 Appel $this->mailer->send()...');
                $this->mailer->send($email);
                $this->logger->info('✅✅✅ $this->mailer->send() EXÉCUTÉ SANS ERREUR');
                
                $response = [
                    'success' => true,
                    'message' => 'Un email de réinitialisation a été envoyé. Vérifiez votre boîte de réception.',
                    'detected_role' => $role,
                    'debug' => [
                        'email_sent_to' => $user->getEmail(),
                        'token_generated' => true,
                        'token_saved' => true,
                        'mailer_called' => true,
                        'check_mailtrap_inbox' => 'Vérifiez votre inbox Mailtrap maintenant!'
                    ]
                ];

                // En mode dev, afficher l'URL
                if ($this->getParameter('kernel.environment') === 'dev') {
                    $response['dev_reset_url'] = $resetUrl;
                    $this->logger->info('🔗 DEV URL: ' . $resetUrl);
                }

                $this->logger->info('🎉 ===== FIN - SUCCÈS =====');
                return new JsonResponse($response);

            } catch (\Exception $e) {
                // Erreur d'envoi d'email
                $this->logger->error('❌❌❌ ERREUR LORS DE $this->mailer->send()');
                $this->logger->error('❌ Message: ' . $e->getMessage());
                $this->logger->error('❌ Code: ' . $e->getCode());
                $this->logger->error('❌ Fichier: ' . $e->getFile() . ':' . $e->getLine());
                $this->logger->error('❌ Stack trace: ' . $e->getTraceAsString());
                
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Erreur lors de l\'envoi de l\'email',
                    'debug' => [
                        'error' => $e->getMessage(),
                        'error_code' => $e->getCode(),
                        'mailer_dsn' => $_ENV['MAILER_DSN'] ?? 'Non configuré',
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ]
                ], 500);
            }

        } catch (\Throwable $e) {
            $this->logger->error('💥 ERREUR GÉNÉRALE');
            $this->logger->error('💥 Message: ' . $e->getMessage());
            $this->logger->error('💥 Stack trace: ' . $e->getTraceAsString());
            
            return new JsonResponse([
                'success' => false,
                'message' => 'Une erreur est survenue.',
                'debug' => [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]
            ], 500);
        }
    }

    /**
     * Template HTML pour l'email de réinitialisation
     */
    private function createResetEmailTemplate(string $userName, string $resetUrl, string $role): string
    {
        $roleText = $role === 'candidate' ? 'Candidat' : 'Recruteur';
        
        return "
        <!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: Arial, Helvetica, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    background: #f4f4f4; 
                }
                .email-container { 
                    max-width: 600px; 
                    margin: 40px auto; 
                    background: white; 
                    border-radius: 10px; 
                    overflow: hidden; 
                    box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
                }
                .email-header { 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                    color: white; 
                    padding: 40px 20px; 
                    text-align: center; 
                }
                .email-header h1 { 
                    font-size: 28px; 
                    margin: 10px 0; 
                }
                .email-body { 
                    padding: 40px 30px; 
                }
                .email-body p { 
                    margin-bottom: 15px; 
                    font-size: 16px; 
                }
                .reset-button { 
                    display: inline-block; 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                    color: white !important; 
                    padding: 15px 40px; 
                    text-decoration: none; 
                    border-radius: 50px; 
                    margin: 20px 0; 
                    font-weight: bold; 
                    text-align: center; 
                }
                .warning-box { 
                    background: #fff3cd; 
                    border-left: 4px solid #ffc107; 
                    padding: 15px; 
                    margin: 20px 0; 
                    border-radius: 5px; 
                }
                .email-footer { 
                    background: #f9f9f9; 
                    padding: 20px; 
                    text-align: center; 
                    font-size: 12px; 
                    color: #666; 
                    border-top: 1px solid #eee; 
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='email-header'>
                    <div style='font-size: 50px;'>🔐</div>
                    <h1>Réinitialisation de mot de passe</h1>
                    <p>ProLink - {$roleText}</p>
                </div>
                
                <div class='email-body'>
                    <p>Bonjour <strong>" . htmlspecialchars($userName) . "</strong>,</p>
                    
                    <p>Vous avez demandé à réinitialiser votre mot de passe ProLink.</p>
                    
                    <div style='text-align: center;'>
                        <a href='" . htmlspecialchars($resetUrl) . "' class='reset-button'>
                            Réinitialiser mon mot de passe
                        </a>
                    </div>
                    
                    <div class='warning-box'>
                        <strong>⚠️ Important:</strong><br>
                        Ce lien est valide pendant <strong>1 heure</strong>.<br>
                        Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.
                    </div>
                    
                    <p style='font-size: 14px; color: #666; margin-top: 30px;'>
                        Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur:<br>
                        <span style='word-break: break-all; color: #667eea;'>" . htmlspecialchars($resetUrl) . "</span>
                    </p>
                </div>
                
                <div class='email-footer'>
                    <p><strong>ProLink</strong> - Plateforme de recrutement</p>
                    <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Page de réinitialisation
     */
    #[Route('/reset-password/{token}', name: 'app_reset_password_page', methods: ['GET'])]
    public function resetPasswordPage(string $token): Response
    {
        $this->logger->info('🔍 Accès page reset avec token: ' . substr($token, 0, 10) . '...');

        try {
            $user = $this->findUserByToken($token);

            if (!$user) {
                $this->addFlash('error', 'Token de réinitialisation invalide ou expiré.');
                return $this->redirectToRoute('app_login');
            }

            if ($user->getResetTokenExpiresAt() < new \DateTimeImmutable()) {
                $this->addFlash('error', 'Le lien a expiré. Faites une nouvelle demande.');
                return $this->redirectToRoute('app_login');
            }

            return $this->render('security/reset_password.html.twig', [
                'token' => $token,
                'email' => $user->getEmail(),
                'userName' => $user->getNomEtPrenom()
            ]);

        } catch (\Exception $e) {
            $this->logger->error('Erreur: ' . $e->getMessage());
            $this->addFlash('error', 'Une erreur est survenue.');
            return $this->redirectToRoute('app_login');
        }
    }

    /**
     * Traitement réinitialisation
     */
    #[Route('/reset-password/{token}', name: 'app_reset_password', methods: ['POST'])]
    public function resetPassword(Request $request, string $token): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            $password = $data['password'] ?? null;
            $confirmPassword = $data['confirmPassword'] ?? null;

            if (!$password || !$confirmPassword) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Les mots de passe sont requis'
                ], 400);
            }

            if ($password !== $confirmPassword) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Les mots de passe ne correspondent pas'
                ], 400);
            }

            if (strlen($password) < 6) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Le mot de passe doit contenir au moins 6 caractères'
                ], 400);
            }

            if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Le mot de passe doit contenir au moins une majuscule, une minuscule et un chiffre'
                ], 400);
            }

            $user = $this->findUserByToken($token);

            if (!$user) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Token invalide'
                ], 400);
            }

            if ($user->getResetTokenExpiresAt() < new \DateTimeImmutable()) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Le lien a expiré'
                ], 400);
            }

            $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
            $user->setPassword($hashedPassword);
            $user->setResetToken(null);
            $user->setResetTokenExpiresAt(null);

            $this->entityManager->flush();

            $this->logger->info('✅ Mot de passe réinitialisé pour: ' . $user->getEmail());

            return new JsonResponse([
                'success' => true,
                'message' => 'Votre mot de passe a été réinitialisé avec succès. Redirection...'
            ]);

        } catch (\Exception $e) {
            $this->logger->error('Erreur: ' . $e->getMessage());
            
            return new JsonResponse([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    /**
     * Rechercher utilisateur par token
     */
    private function findUserByToken(string $token)
    {
        $user = $this->entityManager->getRepository(Candidat::class)->findOneBy(['resetToken' => $token]);
        
        if (!$user) {
            $user = $this->entityManager->getRepository(Recruteurs::class)->findOneBy(['resetToken' => $token]);
        }

        return $user;
    }

    /**
     * Déconnexion
     */
    #[Route('/logout', name: 'app_logout', methods: ['GET'])]
    public function logout(): void
    {
        throw new \Exception('This method can be blank - it will be intercepted by the logout key on your firewall');
    }
}