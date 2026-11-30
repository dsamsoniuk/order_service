<?php

namespace App\Service;

use App\Dto\ProductDto;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;

class ProductService {
    public function __construct(
        private EntityManagerInterface $em
    ){}
    /**
     * Update/Add product
     * @param Product $product
     * @param ProductDto $dto
     * @return void
     */
    public function update(Product $product, ProductDto $dto): void {
        $product->setName($dto->name);
        $product->setDescription($dto->description);
        $product->setPrice($dto->price);

        $this->em->persist($product);
        $this->em->flush();
    }
}
