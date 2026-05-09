<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Cast;
use stdClass;

// Fixtures declared in global scope to avoid re-declaration issues across runs.

class CastSource
{
    public string $name  = 'Pavel';
    public int    $age   = 30;
    public string $extra = 'ignored';
}

class CastTarget
{
    public string $name = '';
    public int    $age  = 0;
}


class CastTest extends TestCase
{

    public function testObjectCopiesMatchingProperties(): void
    {
        $src = new CastSource();
        $tgt = Cast::object($src, new CastTarget());

        $this->assertSame('Pavel', $tgt->name);
        $this->assertSame(30, $tgt->age);
        $this->assertFalse(property_exists($tgt, 'extra'));
    }


    public function testObjectWithFilterClosure(): void
    {
        $src = new CastSource();
        $tgt = Cast::object($src, new CastTarget(), fn($k, $v) => is_string($v) ? strtoupper($v) : $v);

        $this->assertSame('PAVEL', $tgt->name);
        $this->assertSame(30, $tgt->age);
    }


    public function testObjectClassCreatesNewInstance(): void
    {
        $src    = new CastSource();
        $result = Cast::objectClass($src, CastTarget::class);

        $this->assertInstanceOf(CastTarget::class, $result);
        $this->assertSame('Pavel', $result->name);
    }


    public function testObjectDoesNotModifySource(): void
    {
        $src = new CastSource();
        Cast::object($src, new CastTarget());

        $this->assertSame('Pavel', $src->name);
        $this->assertSame('ignored', $src->extra);
    }

}
