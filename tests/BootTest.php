<?php

namespace App\Tests;

use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class BootTest extends KernelTestCase
{
    #[Test]
    public function it_boots(): void
    {
        $this->bootKernel()->getContainer();
    }
}
