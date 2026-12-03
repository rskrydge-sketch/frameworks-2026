<?php

namespace App\Validator\Product;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class UniqueProductName extends Constraint
{
    public string $message = 'Product with name "{{ value }}" already exists';
}