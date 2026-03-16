<?php

namespace App\DataFixtures;

use App\Entity\User; // On importe ton entité User
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Création d'un utilisateur ADMIN
        $admin = new User();
        $admin->setEmail('admin@gmail.com'); // Email de connexion
        $admin->setRoles(['ROLE_ADMIN']); // Rôle admin
$admin->setNomEtPrenom('Administrateur');
        // Mot de passe haché
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin1234');
        $admin->setPassword($hashedPassword);

        $manager->persist($admin);
        $manager->flush();
    }
}
