<?php

namespace App\Tests;

use App\Service\SMSService\SMSClientException;
use App\Service\SMSService\SMSClientInterface;
use App\Service\SMSService\SMSService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class SmsServiceTest extends KernelTestCase
{
    public function testCreateConnection(): void
    {
        $container =$this->getContainer();

        $logger = $container->get(LoggerInterface::class);

        $clientMock = $this->createMock(SMSClientInterface::class);
        $clientMock->expects($this->once())
            ->method('connect')
            ->with(username: '',password: '',path: '')
            ->willThrowException(new SMSClientException('Username is empty', 1));

        $service = new SMSService($logger, $clientMock, '', '' ,'' ,'');

        $result = $service->request('sds');
        self::assertArrayHasKey('error', $result);
        self::assertArraysAreEqual([
            'error' => [
                'message' => 'Username is empty',
                'code' => 1
            ]
        ], $result);
    }
}
