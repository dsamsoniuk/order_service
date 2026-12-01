<?php

namespace App\Controller;

use App\Entity\Basket;
use App\Entity\Product;
use App\Factory\BasketFactory;
use App\Repository\BasketRepository;
use App\Service\BasketService;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/basket', name: 'api_basket')]
final class BasketController extends AbstractController
{
    #[Route('', name: '_index', methods: ['GET'])]
    public function index(BasketRepository $basketRepository): JsonResponse
    {
        /**
         * @var Basket $basket
         */
        $basket = $basketRepository->findOneBy(['active' => true]);
        $message = '';
        if ($basket == null) {
            $basket = BasketFactory::createOne();
            $message = 'koszyk utworzony';
        }
        
        return $this->json([
            'message' => $message,
            'products' => $basket->getProducts()->toArray(),
        ]);
    }

    #[Route('/add/{product}', name: '_add_product', methods: ['GET'])]
    public function addProduct(
        ?Product $product,
        BasketRepository $basketRepository, 
        BasketService $basketService
        ): JsonResponse
    {

        try {
            if ($product === null) {
                throw new Exception('No product');
            }
            /**
             * @var Basket $basket
             */
            $basket = $basketRepository->findOneBy(['active' => true]);

            if ($basket == null) {
                throw new Exception('No basket');
            }

            $basketService->addProduct($basket, $product);

            return $this->json(['message' => 'Product added']);

        } catch (Exception $e) {
            return $this->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

    }
    
}
