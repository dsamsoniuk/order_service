# Order service

Projekt zamówień, pozwala na proste zamawianie i tworzenie nowych produktów.

### Required

- docker composer

### Projekt status - unittest

[![PHP - tests](https://github.com/dsamsoniuk/order_service/actions/workflows/php.yml/badge.svg)](https://github.com/dsamsoniuk/order_service/actions/workflows/php.yml)

### Install

```
composer install
php bin/console doctrine:migrations:migrate
```

### Run server

```
docker compose up
```

### Route

```
  Name                     Method   Path                           
 ------------------------ -------- ------------------------------- 
  api_basket_index         GET      /api/basket                    
  api_basket_add_product   GET      /api/basket/add/{product}      
  app_main                 GET      /main                          
  api_order_create         POST     /api/order/create              
  api_product_list         GET      /api/product/list              
  api_product_show         GET      /api/product/show/{product}    
  api_product_update       PATCH    /api/product/update/{product}  
  api_product_add          POST     /api/product/add               
 ------------------------ -------- ------------------------------- 
 ```


 ### Components

 #### Soap serwis SMS

https://dev.serwersms.pl/soap/wprowadzenie

Error codes:

```
1 - No username (check env file)
2 - No password (check env file)
3 - No path (check env file)
4 - SMSSerwer problem (check log files)
5 - Sms Service - server problem (check log files)
```

Example

```
public function index(SMSService $service) {
    //$res = $service->request('payments_index');
    $res = $service->request('__getFunctions');
}
```