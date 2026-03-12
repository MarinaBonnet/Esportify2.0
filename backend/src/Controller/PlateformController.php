<?php

namespace App\Controller;

use App\Repository\TournamentRepository;
use App\Repository\ScoreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlateformController extends AbstractController
{
    #[Route('/plateforme', name: 'app_plateforme')]
    public function index(
        TournamentRepository $tournamentRepository,
        ScoreRepository $scoreRepository
    ): Response {
        // Tournois
        $ongoing  = $tournamentRepository->findOngoing();
        $upcoming = $tournamentRepository->findUpcoming();
        $finished = $tournamentRepository->findFinished();

        // Scores (leaderboard)
        $scores = $scoreRepository->findBy([], ['value' => 'DESC'], 10);

        return $this->render('plateforme/index.html.twig', [
            'ongoing'  => $ongoing,
            'upcoming' => $upcoming,
            'finished' => $finished,
            'scores'   => $scores,
        ]);
    }
}
