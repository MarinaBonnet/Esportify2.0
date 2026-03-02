<?php

namespace App\DataFixtures;

use App\Entity\Player;
use App\Entity\PlayerStat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PlayerStatFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Joueurs simples
        for ($i = 1; $i <= 9; $i++) {
            $player = $this->getReference('player_' . $i, Player::class);
            $stats = $this->generateStats($player);
            $manager->persist($stats);
        }

        // Joueur organisateur
        $playerOrganizer = $this->getReference('player_organizer_profile', Player::class);
        $stats = $this->generateStats($playerOrganizer);
        $manager->persist($stats);

        $manager->flush();
    }

    private function generateStats($player): PlayerStat
    {
        $stats = new PlayerStat();
        $stats->setPlayer($player);

        $matches = rand(5, 40);
        $wins = rand(0, $matches);
        $losses = $matches - $wins;

        $kills = rand(20, 300);
        $deaths = rand(10, 250);
        $assists = rand(5, 150);

        $stats->setMatchesPlayed($matches);
        $stats->setWins($wins);
        $stats->setLosses($losses);
        $stats->setKills($kills);
        $stats->setDeaths($deaths);
        $stats->setAssists($assists);
        $stats->setRatio($deaths > 0 ? $kills / $deaths : $kills);

        return $stats;
    }

    public function getDependencies(): array
    {
        return [
            PlayerFixture::class,
        ];
    }
}
