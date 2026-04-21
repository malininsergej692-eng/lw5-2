<?php

require 'vendor/autoload.php';

use App\MyChocolateFactory;

$factory = new MyChocolateFactory();

echo "Заказ Bounty:\n";
$bounty = $factory->orderSnack('bounty');
echo "\n";

echo "Заказ Snickers:\n";
$snickers = $factory->orderSnack('snickers');
echo "\n";

echo "Заказ Twix:\n";
$twix = $factory->orderSnack('twix');
echo "\n";
