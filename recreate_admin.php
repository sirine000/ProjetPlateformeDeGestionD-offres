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
$conn = $container->get('doctrine.dbal.default_connection');

// Delete the admin
$conn->executeStatement("DELETE FROM user WHERE email = 'admin@prolink.com'");
echo "Old admin deleted.\n";

// Create fresh User
$user = new User();
$user->setEmail('admin@prolink.com');
$user->setNomEtPrenom('Administrateur ProLink');
$user->setRoles(['ROLE_ADMIN']);
$user->setIsActive(true);

$hasher = $container->get('security.user_password_hasher');
$user->setPassword($hasher->hashPassword($user, 'admin123'));

$em->persist($user);
$em->flush();

echo "New admin created with password: admin123\n";
echo "Hash: " . $user->getPassword() . "\n";

// Verify
$ok = password_verify('admin123', $user->getPassword());
echo "password_verify: " . ($ok ? 'YES ✅' : 'NO ❌') . "\n";
