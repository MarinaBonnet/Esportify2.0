<?php

namespace App\DataFixtures;

use App\Entity\Tournament;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory as FakerFactory;

class TournamentFixture extends Fixture implements DependentFixtureInterface
{
    public const TOURNAMENT_REFERENCE = 'tournament_';

    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        // On récupère le joueur-organisateur
        $organizer = $this->getReference('player_organizer', User::class);

        for ($i = 1; $i <= 3; $i++) {
            $tournament = new Tournament();
            $tournament->setName($faker->catchPhrase());
            $tournament->setStartDate(
                \DateTimeImmutable::createFromMutable(
                    $faker->dateTimeBetween('-1 month', 'now')
                )
            );
            $tournament->setEndDate(
                \DateTimeImmutable::createFromMutable(
                    $faker->dateTimeBetween('now', '+1 month')
                )
            );

            $tournament->setOrganizer($organizer);
            $tournament->setStatus('pending');

            $manager->persist($tournament);
            $this->addReference(self::TOURNAMENT_REFERENCE . $i, $tournament);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixture::class,
        ];
    }
}
