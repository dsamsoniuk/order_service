<?php

namespace App\Service;

use App\Entity\Basket;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;

class BasketService {
    public function __construct(
        private EntityManagerInterface $em
    ){}
    /**
     * Update/Add product
     * @param Basket $basket
     * @param Product $product
     * @return void
     */
    public function addProduct(Basket $basket, Product $product): void {
        $basket->addProduct($product);

        $this->em->persist($basket);
        $this->em->flush();
    }
}
