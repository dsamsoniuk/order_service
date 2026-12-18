<?php

namespace App\Service\SMSService;

use Exception;
use Psr\Log\LoggerInterface;
use SoapFault;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SMSService {
    public function __construct(
        private LoggerInterface $logger,
        private SMSClientInterface $client,
        #[Autowire("%env(APP_ENV)%")] private  string $env,
        #[Autowire("%env(string:SMS_USER)%")] private  string $username,
        #[Autowire("%env(string:SMS_PASSW)%")] private  string $password,
        #[Autowire("%env(string:SMS_PATH)%")] private  string $path,
    ){}

    public function request(string $method, ?array $params = null): mixed {

        try {
            $this->client->connect(
                $this->username,
                $this->password,
                $this->path,
            );

            return $this->client->request($method, $params);
        } catch (SMSClientException $e) {
            
            $this->logger->emergency($e->getMessage(), [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'e' => $e,
            ]);

            return ['error' => [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]];

        } catch (SMSSerwisException $e) {
            $this->logger->emergency($e->getMessage(), [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'e' => $e,
            ]);

            return ['error' => [
                'message' => "SMSSerwer problem",
                'code' => 4,
            ]];

        } catch (SoapFault|Exception $e) {
            $this->logger->emergency($e->getMessage(), [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'e' => $e,
            ]);

            return ['error' => [
                'message' => "Sms Service - server problem",
                'code' => 5,
            ]];
        }
    }
}




