<?php

declare(strict_types=1);

require_once __DIR__ . '/index.php';

class InvalidFoodItem extends FoodItem
{
public function getSku(): string
    {
        return "INVALID";
    }
}