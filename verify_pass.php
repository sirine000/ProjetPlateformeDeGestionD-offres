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
$user = $em->getRepository(User::class)->findOneBy(['email' => 'admin@prolink.com']);
if (!$user) { die("User not found\n"); }
echo "Hash: " . $user->getPassword() . "\n";
$result = password_verify('admin', $user->getPassword());
echo "password_verify('admin'): " . ($result ? 'YES ✅' : 'NO ❌') . "\n";
