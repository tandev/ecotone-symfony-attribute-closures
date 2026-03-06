<?php

namespace App\Middleware;

use App\Attribute\Locking;
use Ecotone\Messaging\Attribute\Interceptor\Around;
use Ecotone\Messaging\Handler\Processor\MethodInvoker\MethodInvocation;
use Symfony\Flex\Lock;

class AttributeReadingMiddleware
{
    #[Around(pointcut: Locking::class)]
    public function lock(MethodInvocation $methodInvocation, Locking $locking): mixed
    {
        return $methodInvocation->proceed();
    }
}
