<?php
require 'vendor/autoload.php';

use App\Kernel;
use Symfony\Component\Dotenv\Dotenv;

(new Dotenv())->bootEnv(__DIR__.'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();
$container = $kernel->getContainer();
$connection = $container->get('doctrine.dbal.default_connection');

$sql = "SELECT * FROM user WHERE email = 'admin@prolink.com'";
$stmt = $connection->executeQuery($sql);
$user = $stmt->fetchAssociative();

if ($user) {
    echo "Raw DB Data for admin@prolink.com:\n";
    foreach ($user as $key => $value) {
        echo "[$key] => " . (is_null($value) ? 'NULL' : $value) . "\n";
    }
} else {
    echo "User NOT found in raw DB.\n";
}
