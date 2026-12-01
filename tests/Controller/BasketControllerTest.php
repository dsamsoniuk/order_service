<?php

namespace App\Tests\Controller;

use App\Factory\BasketFactory;
use App\Factory\ProductFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class BasketControllerTest extends WebTestCase
{
    use Factories, ResetDatabase;
    public function testGetProductsFromBasket(): void
    {

        $client = static::createClient();

        BasketFactory::createOne([
            'addProducts' => ProductFactory::createMany(3)
        ]);

        $client->jsonRequest('GET', "/api/basket");

        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);

        self::assertCount(3, $data['products']);
    }
    public function testAddProductToBasket(): void
    {
        $client = static::createClient();

        $basket = BasketFactory::createOne();
        $fakeProduct = ProductFactory::createOne();
        $productId = $fakeProduct->getId();
    
        $client->jsonRequest('GET', "/api/basket/add/{$productId}");

        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);
        
        self::assertSame("Product added", $data['message']);

        /**
         * Verifing
         */
        $client->jsonRequest('GET', "/api/basket");

        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);

        self::assertCount(1, $data['products']);
    }


}
