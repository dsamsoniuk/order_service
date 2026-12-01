<?php

namespace App\MessageHandler;

use App\Message\OrderCreate;
use App\Service\OrderService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class OrderCreateHandler{
    public function __construct(
        private OrderService $orderService
    ){}
    public function __invoke(OrderCreate $message): void
    {
        $this->orderService->create();
    }
}
