<?php

namespace App\Service\SMSService;

use SoapClient;

class SMSClient implements SMSClientInterface {
    private SoapClient $client;

    public function connect(
        ?string $username,
        ?string $password,
        ?string $path,
    ): void {
        if ($username == null) {
            throw new SMSClientException("Username is empty", 1);
        }
        if ($password == null) {
            throw new SMSClientException("Password is empty", 2);
        }
        if ($path == null) {
            throw new SMSClientException("Path wsdl is empty", 3);
        }
        
        $this->client = new SoapClient($path, [
            'login'      => $username,
            'password'   => $password,
            'trace'      => true, // Turn on __getLastRequest()
            'exceptions' => true, // SoapFault
        ]);
    }
    public function request(string $method, ?array $params = null): mixed{

        if ($params) {
            $response =  $this->client->{$method}($params);
        }
        $response = $this->client->{$method}();

        if (is_string($response)) {
            $response = json_decode($response, true);
        }

        if (isset($response['error'])) {
            throw new SMSSerwisException($response['error']['message'], $response['error']['code']);
        }

        return $response;
    }
}