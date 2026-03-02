<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;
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
        // --- ADMIN ---
        $admin = new User();
        $admin->setEmail('admin@esportify.com');
        $admin->setRoles(['ROLE_ADMIN']);
        

        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'admin123')
        );

        $manager->persist($admin);


            // --- JOUEUR ORGANISATEUR --- //
            $playerOrganizer = new User();
            $playerOrganizer->setEmail('playerorganizer@esportify.com');
            $playerOrganizer->setRoles(['ROLE_USER', 'ROLE_ORGANIZER']);
            
            $playerOrganizer->setPassword( $this->passwordHasher->hashPassword($playerOrganizer, 'password')
            );
            $manager->persist($playerOrganizer);
            $this->addReference(self::PLAYER_ORGANIZER_REFERENCE, $playerOrganizer);

        // --- PLAYERS ---
        for ($i = 1; $i <= 9; $i++) {
            $user = new User();
            $user->setEmail("player$i@esportify.com");
            $user->setRoles(['ROLE_USER']);
            

            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'password')
            );

            $manager->persist($user);

            // Référence pour les autres fixtures

            $this->addReference(self::USER_REFERENCE . $i, $user);
        }

        $manager->flush();
    }
}
