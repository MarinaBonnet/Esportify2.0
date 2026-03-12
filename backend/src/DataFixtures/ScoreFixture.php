<?php

namespace App\DataFixtures;

use App\Entity\Score;
use App\Entity\GameMatch;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory as FakerFactory;

class ScoreFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        // MatchFixtures doit avoir créé 6 matchs
        for ($i = 1; $i <= 6; $i++) {

            $match = $this->getReference('match_' . $i, GameMatch::class);

            // On récupère les joueurs des équipes
            $playersTeamA = $match->getTeamA()->getPlayers();
            $playersTeamB = $match->getTeamB()->getPlayers();

            // Score équipe A
            $scoreA = new Score();
            $scoreA->setGameMatch($match);
            $scoreA->setTeam($match->getTeamA());
            $scoreA->setPlayer($playersTeamA[0]); // un joueur de l’équipe A
            $scoreA->setValue(rand(0, 16));
            $scoreA->setMapName($faker->randomElement(['Dust2', 'Inferno', 'Mirage', 'Ascent', 'Bind']));
            $scoreA->setKills(rand(5, 30));
            $scoreA->setDeaths(rand(5, 30));
            $scoreA->setAssists(rand(0, 15));
            $scoreA->setCreatedAt(new \DateTimeImmutable());
            $manager->persist($scoreA);

            // Score équipe B
            $scoreB = new Score();
            $scoreB->setGameMatch($match);
            $scoreB->setTeam($match->getTeamB());
            $scoreB->setPlayer($playersTeamB[0]); // un joueur de l’équipe B
            $scoreB->setValue(rand(0, 16));
            $scoreB->setMapName($faker->randomElement(['Dust2', 'Inferno', 'Mirage', 'Ascent', 'Bind']));
            $scoreB->setKills(rand(5, 30));
            $scoreB->setDeaths(rand(5, 30));
            $scoreB->setAssists(rand(0, 15));
            $scoreB->setCreatedAt(new \DateTimeImmutable());
            $manager->persist($scoreB);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            MatchFixture::class,
        ];
    }
}
