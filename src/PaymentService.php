<?php

namespace App;

use App\Attribute\Locking;
use Ecotone\Modelling\Attribute\CommandHandler;

class PaymentService
{
    #[CommandHandler('foo')]
    #[Locking(static function (): string { return 'foo'; })]
    public function __invoke()
    {

    }
}
