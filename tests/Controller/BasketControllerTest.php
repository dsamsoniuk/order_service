<?php

namespace App\Tests\Controller;

use App\Factory\BasketFactory;
use App\Factory\ProductFactory;
use App\Factory\UserFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class BasketControllerTest extends WebTestCase
{
    use Factories, ResetDatabase;
    public function testGetProductsFromBasket(): void
    {

        $client = static::createClient();
        $fakeUser = UserFactory::createOne();

        $fakeBasket = BasketFactory::createOne([
            'user' => $fakeUser,
            'addProducts' => ProductFactory::createMany(3)
        ]);

        $basketId = $fakeBasket->getId();
        $client->jsonRequest('GET', "/basket/{$basketId}");

        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);

        self::assertCount(3, $data['products']);
    }
    public function testAddProductToBasket(): void
    {

        $client = static::createClient();
        $fakeUser = UserFactory::createOne();

        $fakeBasket = BasketFactory::createOne([
            'user' => $fakeUser,
        ]);
        $fakeProduct = ProductFactory::createOne();

        $basketId = $fakeBasket->getId();
        $productId = $fakeProduct->getId();
        $client->jsonRequest('GET', "/basket/{$basketId}/add/{$productId}");

        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);
        
        self::assertSame("Product added", $data['message']);
        /**
         * Verifing
         */
        $client->jsonRequest('GET', "/basket/{$basketId}");

        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);

        self::assertCount(1, $data['products']);
    }


}
