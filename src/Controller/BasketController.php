<?php

namespace App\Controller;

use App\Entity\Basket;
use App\Entity\Product;
use App\Service\BasketService;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class BasketController extends AbstractController
{
    #[Route('/basket/{basket}', name: 'app_basket', methods: ['GET'])]
    public function index(?Basket $basket): JsonResponse
    {
        if ($basket === null) {
            return $this->json(['message' => 'No basket']);
        }
        
        return $this->json([
            'products' => $basket->getProducts()->toArray(),
        ]);
    }

    #[Route('/basket/{basket}/add/{product}', name: 'app_basket_add_product', methods: ['GET'])]
    public function addProduct(
        ?Basket $basket, 
        ?Product $product,
        BasketService $basketService
        ): JsonResponse
    {

        try {
            if ($basket === null) {
                throw new Exception('No basket');
            }
            if ($product === null) {
                throw new Exception('No product');
            }

            $basketService->addProduct($basket, $product);
            return $this->json(['message' => 'Product added']);

        } catch (Exception $e) {
            return $this->json(['message' => $e->getMessage()]);
        }

    }
    
}
