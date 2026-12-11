<?php

namespace App\Service;

use App\Entity\Basket;
use App\Entity\Order;
use App\Repository\BasketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;

class OrderService {
    public function __construct(
        private EntityManagerInterface $em,
        private BasketRepository $basketRepository,
        private LoggerInterface $logger
    ){}
    public function create(): void
    {
        try {
            /**
             * @var ?Basket $basket
             */
            $basket = $this->basketRepository->findOneBy(['active' => true]);

            if ($basket == null) {
                throw new Exception('No active basket');
            }
            $basket->setActive(false);

            $order = new Order();
            $order->setBasket($basket);

            $this->em->persist($order);
            $this->em->flush();

        } catch (Exception $e) {

            $this->logger->error($e->getMessage(), [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'e' => $e,
            ]);
        }
    }
}
