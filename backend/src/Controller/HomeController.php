<?php
namespace App\Controller;

use App\Repository\GameEventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(GameEventRepository $gameEventRepository): Response
    {
        $events = $gameEventRepository->findAll([], ['id' => 'DESC'],10);
        $teams = [
        [
            'name' => 'Laura',
            'photo' => 'images/laura.jpg',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore est, voluptatum...'
        ],
        [
            'name' => 'Mike',
            'photo' => 'images/mike.jpg',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Eveniet molestiae...'
        ],
        [
            'name' => 'Marina',
            'photo' => 'images/image_manga.jpg',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum, accusantium...'
        ],
    ];

        $gallery = [
            'images/photoEsport2.jpeg',
            'images/photo_esport3.jpg',
            'images/photo_esport.jpg',
            'images/photo_esport4.jpg',
            'images/photo_esport3.jpg',
        ];

        return $this->render('home/index.html.twig', [
            'events' => $events,
            'teams' =>$teams,
            'gallery' =>$gallery,
        ]);
    }
}
