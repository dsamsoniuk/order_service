<?php

namespace App\Controller;

use App\Dto\ProductDto;
use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\ProductService;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Polyfill\Intl\Normalizer\Normalizer;

#[Route('/api/product', name: 'api_product')]
final class ProductController extends AbstractController
{
    #[Route('/list', name: '_list', methods: ['GET'])]
    public function index(
        ProductRepository $productRepo
    ): JsonResponse
    {
        /**
         * @var array<Product> $products
         */
        $products = $productRepo->findBy([], limit: 15);

        return $this->json([
            'products' => $products
        ]);
    }

    #[Route('/show/{product}', name: '_show', methods: ['GET'])]
    public function show(?Product $product): JsonResponse
    {

        if ($product == null) {
            return $this->json(['message' => 'Product not found'], Response::HTTP_NOT_FOUND);
        }
        return $this->json($product);
    }

    #[Route('/update/{product}', name: '_update', methods: ['PATCH'])]
    #[Route('/add', name: '_add', methods: ['POST'])]
    public function update(
        ?Product $product, 
        #[MapRequestPayload()] ProductDto $productDto,
        ProductService $productService,
        LoggerInterface $logger
        ): JsonResponse
    {
        $isNew = $product === null;

        if ($isNew) {
            $product = new Product();
        }

        try {
            $productService->update($product, $productDto);
            $message = $isNew ? "Product added" : "Product updated";

            return $this->json(['message' => $message]);

        } catch (Exception $e) {
            $logger->error('Product update error', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'exception' => $e,
            ]);

            return $this->json(['message' => 'Product update failed'], Response::HTTP_BAD_REQUEST);
        }
    }

}
