<?php

namespace App\Snacks;

use SnackLibrary\Snack;

class Snickers extends Snack
{
    public function __construct()
    {
        $this->name = 'Snickers';
        $this->chocolate = 'Молочный';
        $this->toppings = ['Арахис', 'Карамель', 'Нуга'];
    }

    public function cut(): void
    {
        echo "snack нужно резать по вертикали кусочками\n";
    }
}
