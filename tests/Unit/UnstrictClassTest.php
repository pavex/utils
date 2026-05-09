<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\UnstrictClass;

class UnstrictClassTest extends TestCase
{

    public function testGetReturnsNull(): void
    {
        $o = new UnstrictClass();
        $this->assertNull($o->nonExistent);
        $this->assertNull($o->foo);
    }

}
