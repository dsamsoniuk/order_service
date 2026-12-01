<?php

namespace App\Controller;

use App\Entity\Basket;
use App\Entity\Order;
use App\Repository\BasketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/order', name: 'api_order')]
final class OrderController extends AbstractController
{
    #[Route('/create', name: '_create', methods: ['POST'])]
    public function create(
        EntityManagerInterface $em,
        BasketRepository $basketRepository,
        LoggerInterface $logger
    ): JsonResponse
    {
        try {
            /**
             * @var Basket $basket
             */
            $basket = $basketRepository->findOneBy(['active' => true]);

            if ($basket == null) {
                throw new Exception('No active basket');
            }
            $basket->setActive(false);

            $order = new Order();
            $em->persist($order);
            $em->persist($basket);
            $em->flush();

        } catch (Exception $e) {

            $logger->error($e->getMessage(), [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'e' => $e,
            ]);

            return $this->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        return $this->json([
            'message' => 'Order created',
            'orderId' => $order->getId()
        ]);
    }
}
