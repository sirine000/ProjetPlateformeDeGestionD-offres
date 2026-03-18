<?php
require 'vendor/autoload.php';

use App\Kernel;
use App\Entity\User;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Security\Core\User\UserInterface;

(new Dotenv())->bootEnv(__DIR__.'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();
$container = $kernel->getContainer();

$email = 'admin@prolink.com';
$password = 'admin';

echo "--- Authentication Test ---\n";
echo "Email: $email\n";
echo "Password: $password\n\n";

// 1. Get User Provider
$userProvider = $container->get('security.user_providers')->getProviders()[0] ?? null;
if (!$userProvider) {
    // Try to get it directly if possible or from another service
    echo "Default provider not found in chain, trying to load App\Entity\User directly...\n";
}

try {
    $em = $container->get('doctrine.orm.entity_manager');
    $user = $em->getRepository(User::class)->findOneBy(['email' => $email]);
    
    if (!$user) {
        die("❌ User not found in database.\n");
    }
    
    echo "✅ User found: " . $user->getEmail() . " (ID: " . $user->getId() . ")\n";
    echo "Roles: " . implode(', ', $user->getRoles()) . "\n";
    
    // 2. Test Password Hasher
    $hasher = $container->get('security.user_password_hasher');
    $isValid = $hasher->isPasswordValid($user, $password);
    
    if ($isValid) {
        echo "✅ Password is CORRECT.\n";
    } else {
        echo "❌ Password is INCORRECT.\n";
        echo "Current Hash: " . $user->getPassword() . "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
