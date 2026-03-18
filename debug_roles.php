<?php
require 'vendor/autoload.php';

use App\Kernel;
use App\Entity\User;
use Symfony\Component\Dotenv\Dotenv;

(new Dotenv())->bootEnv(__DIR__.'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();
$container = $kernel->getContainer();
$connection = $container->get('doctrine.dbal.default_connection');

$sql = "SELECT email, roles, discr, is_active FROM user WHERE email = 'admin@prolink.com'";
$stmt = $connection->executeQuery($sql);
$user = $stmt->fetchAssociative();

if ($user) {
    echo "Email: " . $user['email'] . "\n";
    echo "Roles (Raw): " . $user['roles'] . "\n";
    echo "Discr: " . $user['discr'] . "\n";
    echo "IsActive: " . $user['is_active'] . "\n";
} else {
    echo "User NOT found.\n";
}
