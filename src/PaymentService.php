<?php

namespace App;

use App\Attribute\Locking;
use Ecotone\Modelling\Attribute\CommandHandler;
use Ecotone\Modelling\Attribute\QueryHandler;

class PaymentService
{
    #[QueryHandler('foo')]
    #[Locking(static function (): string { return 'foo'; })]
    public function __invoke()
    {

    }
}
