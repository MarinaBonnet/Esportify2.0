<?php

namespace App\DataFixtures;

use App\Entity\GameMatch;
use App\Entity\Player;
use App\Entity\Team;
use App\Entity\Tournament;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory as FakerFactory;

class MatchFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        // Arbitre = Player organisateur
        $referee = $this->getReference('player_organizer_profile', Player::class);

        $matchIndex = 1;

        for ($i = 1; $i <= 3; $i++) {

            $tournament = $this->getReference('tournament_' . $i, Tournament::class);

            for ($m = 1; $m <= 2; $m++) {

                $match = new GameMatch();

                // Sélection aléatoire des équipes
                $teamA = $this->getReference('team_' . rand(1, 5), Team::class);
                $teamB = $this->getReference('team_' . rand(1, 5), Team::class);

                while ($teamA === $teamB) {
                    $teamB = $this->getReference('team_' . rand(1, 5), Team::class);
                }

                // Affectation des équipes
                $match->setTeamA($teamA);
                $match->setTeamB($teamB);

                // Tournoi
                $match->setTournament($tournament);

                // Arbitre
                $match->setReferee($referee);

                // Date planifiée
                $match->setScheduledAt(
                    \DateTimeImmutable::createFromMutable(
                        $faker->dateTimeBetween('-1 month', '+1 month')
                    )
                );

                // Statut
                $match->setStatus($faker->randomElement(['scheduled', 'finished', 'pending']));

                // Score global (optionnel)
                $match->setScore($faker->randomElement([null, $faker->numberBetween(0, 5) . '-' . $faker->numberBetween(0, 5)]));

                $manager->persist($match);

                $this->addReference('match_' . $matchIndex, $match);
                $matchIndex++;
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PlayerFixture::class,
            TournamentFixture::class,
            TeamFixture::class,
        ];
    }
}
