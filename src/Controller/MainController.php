<?php

namespace App\Controller;

use App\Message\OrderCreate;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final class MainController extends AbstractController
{
    #[Route('/main', name: 'app_main', methods: ['GET'])]
    public function index(EventDispatcherInterface $dispatcher): JsonResponse
    {

        $dispatcher->dispatch(new OrderCreate());


        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/MainController.php',
        ]);
    }
}
