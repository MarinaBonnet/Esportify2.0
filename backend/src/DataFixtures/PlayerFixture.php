<?php

namespace App\DataFixtures;

use App\Entity\Player;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory as FakerFactory;

class PlayerFixture extends Fixture implements DependentFixtureInterface
{
    public const PLAYER_REFERENCE = 'player_';

    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        // Joueurs simples
        for ($i = 1; $i <= 9; $i++) {

            $user = $this->getReference('user_' . $i, User::class);

            $player = new Player();
            $player->setUser($user);
            $player->setPseudo($faker->userName());

            $manager->persist($player);

            $this->addReference(self::PLAYER_REFERENCE . $i, $player);
        }

        // Joueur organisateur
        $userOrganizer = $this->getReference('player_organizer', User::class);

        $playerOrganizer = new Player();
        $playerOrganizer->setUser($userOrganizer);
        $playerOrganizer->setPseudo($faker->userName());

        $manager->persist($playerOrganizer);

        $this->addReference('player_organizer_profile', $playerOrganizer);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixture::class,
        ];
    }
}
