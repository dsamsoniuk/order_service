<?php

namespace App\Tests\Controller;

use App\Factory\ProductFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class ProductControllerTest extends WebTestCase
{
    use Factories, ResetDatabase;
    public function testProductList(): void
    {

        $client = static::createClient();
        ProductFactory::createMany(15);

        $client->request('GET', '/api/product/list');
        $this->assertResponseIsSuccessful();


        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);

        self::assertCount(15, $data['products']);
    }

    public function testProductShow(): void {
        $client = static::createClient();
        $product = ProductFactory::createOne([
            'name' => 'Bluza niebieska',
            'description' => 'Wysokiej jakości bluza',
            'price' => 300,
        ]);
        $pdotuctId = $product->getId();

        $client->request('GET', "/api/product/show/$pdotuctId");
        $this->assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);

        self::assertSame('Bluza niebieska', $data['name']);
    }

    public function testProductUpdate(): void {
        $client = static::createClient();
        $product = ProductFactory::createOne([
            'name' => 'Bluza niebieska',
            'description' => 'Wysokiej jakości bluza',
            'price' => 300,
        ]);
        $pdotuctId = $product->getId();

        $client->jsonRequest('PATCH', "/api/product/update/$pdotuctId", [
            'name' => 'Czerwona bluza',
            'price' => 230
        ]);
        $this->assertResponseIsSuccessful();
        // self::assertResponseStatusCodeSame(422);

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);
        
        self::assertSame('Product updated', $data['message']);
    }

    public function testProductAddFailed(): void {
        $client = static::createClient();

        $client->jsonRequest('POST', "/api/product/add", [
            'name' => 'Czerwona bluza',
        ]);
        self::assertResponseStatusCodeSame(422);

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);
        
        self::assertSame('price: This value should not be null.', $data['detail']);
    }
    public function testProductAddSuccess(): void {
        $client = static::createClient();

        $client->jsonRequest('POST', "/api/product/add", [
            'name' => 'Czerwona bluza',
            'price' => 300
        ]);
        self::assertResponseIsSuccessful();

        $json = $client->getResponse()->getContent();
        $data = json_decode($json, true);
        
        self::assertSame('Product added', $data['message']);
    }

}
