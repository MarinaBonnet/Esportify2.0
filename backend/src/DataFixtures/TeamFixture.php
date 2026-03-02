<?php

namespace App\DataFixtures;

use App\Entity\Team;
use App\Entity\Player;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory as FakerFactory;

class TeamFixture extends Fixture implements DependentFixtureInterface
{
    public const TEAM_REFERENCE = 'team_';

    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        for ($i = 1; $i <= 5; $i++) {
            $team = new Team();
            $team->setName($faker->company());
            $team->setDescription($faker->sentence());
            $team->setCreatedAt(new \DateTimeImmutable());

            // On ajoute entre 3 et 5 joueurs dans l'équipe
            $playerCount = rand(3, 5);

            for ($j = 1; $j <= $playerCount; $j++) {
                $randomUserIndex = rand(1, 9);
                $player = $this->getReference('player_' . $randomUserIndex, Player::class);
                $team->addPlayer($player);
            }

            // Ajouter le joueur organisateur dans une équipe aléatoire
            if ($i === rand(1, 5)) {
                $playerOrganizer = $this->getReference('player_organizer_profile', Player::class);
                $team->addPlayer($playerOrganizer);
            }

            $manager->persist($team);
            $this->addReference(self::TEAM_REFERENCE . $i, $team);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PlayerFixture::class,
        ];
    }
}
