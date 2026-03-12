<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Role;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixture extends Fixture
{
    public const USER_REFERENCE = 'user_';
    public const PLAYER_ORGANIZER_REFERENCE = 'player_organizer';

    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // --- RÔLES ---
        $roleUser = new Role();
        $roleUser->setName('ROLE_USER');
        $manager->persist($roleUser);

        $roleAdmin = new Role();
        $roleAdmin->setName('ROLE_ADMIN');
        $manager->persist($roleAdmin);

        $roleOrganizer = new Role();
        $roleOrganizer->setName('ROLE_ORGANIZER');
        $manager->persist($roleOrganizer);

        // --- ADMIN ---
        $admin = new User();
        $admin->setEmail('admin@esportify.com');
        $admin->setUsername('admin');
        $admin->addRole($roleAdmin);

        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'admin123')
        );

        $manager->persist($admin);

        // --- JOUEUR ORGANISATEUR ---
        $playerOrganizer = new User();
        $playerOrganizer->setEmail('playerorganizer@esportify.com');
        $playerOrganizer->setUsername('playerorganizer');
        $playerOrganizer->addRole($roleUser);
        $playerOrganizer->addRole($roleOrganizer);

        $playerOrganizer->setPassword(
            $this->passwordHasher->hashPassword($playerOrganizer, 'password')
        );

        $manager->persist($playerOrganizer);
        $this->addReference(self::PLAYER_ORGANIZER_REFERENCE, $playerOrganizer);

        // --- PLAYERS ---
        for ($i = 1; $i <= 9; $i++) {
            $user = new User();
            $user->setEmail("player$i@esportify.com");
            $user->setUsername("player$i");
            $user->addRole($roleUser);

            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'password')
            );

            $manager->persist($user);
            $this->addReference(self::USER_REFERENCE . $i, $user);
        }

        $manager->flush();
    }
}
