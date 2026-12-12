<?php

namespace App\Service\SMSService;


interface SMSClientInterface {
    public function connect(?string $username,?string $password,?string $path): void;
    public function request(string $method, ?array $params = null): mixed;
}