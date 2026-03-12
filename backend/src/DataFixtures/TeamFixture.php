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

        // On récupère TOUS les joueurs une fois pour toutes
        $allPlayers = [];
        for ($i = 1; $i <= 9; $i++) {
            $allPlayers[] = $this->getReference('player_' . $i, Player::class);
        }

        // On mélange pour éviter les doublons
        shuffle($allPlayers);

        // On découpe en groupes de 2 joueurs par équipe
        $chunks = array_chunk($allPlayers, 2);

        for ($i = 1; $i <= 5; $i++) {

            $team = new Team();
            $team->setName($faker->company());
            $team->setDescription($faker->sentence());
            $team->setCreatedAt(new \DateTimeImmutable());

            // On récupère un groupe de joueurs
            $playersForTeam = $chunks[$i - 1] ?? [];

            foreach ($playersForTeam as $player) {
                $player->setTeam($team);
                $team->addPlayer($player);
            }

            // Ajouter le joueur organisateur dans une équipe aléatoire
            if ($i === rand(1, 5)) {
                $playerOrganizer = $this->getReference('player_organizer_profile', Player::class);
                $playerOrganizer->setTeam($team);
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
