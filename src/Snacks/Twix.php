<?php

namespace App\Snacks;

use SnackLibrary\Snack;

class Twix extends Snack
{
    public function __construct()
    {
        $this->name = 'Twix';
        $this->chocolate = 'Молочный';
        $this->toppings = ['Карамель', 'Печенье'];
    }

    public function cut(): void
    {
        echo "snack нужно резать по вертикали палочками\n";
    }
}
