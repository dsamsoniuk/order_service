<?php

namespace App\Tests;

use App\Entity\Basket;
use App\Entity\Order;
use App\Factory\BasketFactory;
use App\Service\OrderService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class OrderServiceTest extends KernelTestCase
{
    use Factories, ResetDatabase;
    public function testCreateOrder(): void
    {
        $basket = BasketFactory::createOne(['active' => true]);

        $container =$this->getContainer();
        /**
         * @var EntityManagerInterface $em
         */
        $em = $container->get('doctrine')->getManager();
        $basketRepo = $em->getRepository(Basket::class);
        $logger = $container->get('logger');

        $service = new OrderService($em, $basketRepo, $logger);
        $service->create();

        $newOrder = $em->getRepository(Order::class)->findOneBy(['basket' => $basket]);

        self::assertNotNull($newOrder, "Order not created");
    }
}
