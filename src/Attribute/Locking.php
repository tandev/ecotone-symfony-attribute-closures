<?php

namespace App\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class Locking
{
    public function __construct(
        public \Closure $resource
    ) {}
}
