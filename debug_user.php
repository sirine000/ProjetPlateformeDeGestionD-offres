<?php
require 'vendor/autoload.php';

use App\Kernel;
use App\Entity\User;
use Symfony\Component\Dotenv\Dotenv;

(new Dotenv())->bootEnv(__DIR__.'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();
$container = $kernel->getContainer();
$em = $container->get('doctrine.orm.entity_manager');

$email = 'admin@prolink.com';
$user = $em->getRepository(User::class)->findOneBy(['email' => $email]);

if ($user) {
    echo "User found!\n";
    $hasher = $container->get('security.user_password_hasher');
    $password = 'Admin123!';
    $hashedPassword = $hasher->hashPassword($user, $password);
    $user->setPassword($hashedPassword);
    $em->flush();
    echo "Password reset to 'Admin123!' successful.\n";
    echo "Roles: " . json_encode($user->getRoles()) . "\n";
} else {
    echo "User NOT found in database.\n";
}
