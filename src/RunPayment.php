<?php

namespace App;

use App\Attribute\Locking;
use Ecotone\Messaging\Attribute\BusinessMethod;
use Ecotone\Modelling\QueryBus;

interface RunPayment extends QueryBus
{
    #[Locking(static function (): string { return 'foo'; })]
    #[BusinessMethod('foo')]
    public function pay(): void;
}
