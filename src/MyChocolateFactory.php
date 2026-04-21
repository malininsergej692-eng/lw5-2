<?php

namespace App;

use SnackLibrary\ChocolateFactory;
use SnackLibrary\Snack;
use App\Snacks\Bounty;
use App\Snacks\Snickers;
use App\Snacks\Twix;
use InvalidArgumentException;

class MyChocolateFactory extends ChocolateFactory
{
    public function createSnack(string $type): Snack
    {
        if ($type === 'bounty') {
            return new Bounty();
        } elseif ($type === 'snickers') {
            return new Snickers();
        } elseif ($type === 'twix') {
            return new Twix();
        }

        throw new InvalidArgumentException("Unknown snack type: " . $type);
    }
}
