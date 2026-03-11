<?php

namespace App\Command;

use App\Repository\GameMatchRepository;
use App\Service\NotificationService;
use DateTimeImmutable;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:match-notifications',
    description: 'Envoie des notifications pour les matchs imminents',
)]
class MatchNotificationsCommand extends Command
{
    public function __construct(
        private GameMatchRepository $matchRepository,
        private NotificationService $notificationService,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $now = new DateTimeImmutable();
        $inFiveMinutes = $now->modify('+5 minutes');

        $matches = $this->matchRepository->findStartingBetween($now, $inFiveMinutes);

        foreach ($matches as $match) {
            foreach ($match->getPlayers() as $player) {
                $this->notificationService->notifyMatchStarting($player->getUser(), $match);
            }
        }

        return Command::SUCCESS;
    }
}
