<?php

namespace App;

use App\Attribute\Locking;

final readonly class OrderService
{
    public function __construct(
        private RunPayment $runPayment,
    ) {}

    public function pay(): void
    {
        $this->runPayment->pay();
    }
}
