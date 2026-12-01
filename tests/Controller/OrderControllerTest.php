<?php

namespace App\Tests\Controller;

use App\Factory\BasketFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class OrderControllerTest extends WebTestCase
{
    use Factories, ResetDatabase;
    public function testCreate(): void
    {
        $client = static::createClient();

        BasketFactory::createOne();

        $client->request('POST', '/api/order/create');

        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        self::assertJson($json);

        $data = json_decode($json, true);

        self::assertSame('Order created', $data['message']);
    }
    public function testTryCreateWithoutBasket(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/order/create');

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);

        $json = $client->getResponse()->getContent();
        self::assertJson($json);

        $data = json_decode($json, true);

        self::assertSame('No active basket', $data['message']);
    }
}
