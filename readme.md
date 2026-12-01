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
