<?php

namespace App\Controller;

use App\Message\OrderCreate;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

#[Route('/api/order', name: 'api_order')]
final class OrderController extends AbstractController
{
    #[Route('/create', name: '_create', methods: ['POST'])]
    public function create(
        EventDispatcherInterface $dispatcher
    ): JsonResponse
    {
        $dispatcher->dispatch(new OrderCreate());

        return $this->json([
            'message' => 'Order sent',
        ]);
    }
}
