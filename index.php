<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Alx\PizzaStoreLib\Store\ItalianPizzaStore;

$store = new ItalianPizzaStore();
$store->orderPizza('margherita');
$store->orderPizza('pepperoni');
$store->orderPizza('veggie');