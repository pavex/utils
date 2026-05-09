<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Arrays;

class ArraysTest extends TestCase
{

    public function testGetDeepValue(): void
    {
        $data = ['a' => ['b' => ['c' => 'deep']]];
        $this->assertSame('deep', Arrays::get($data, ['a', 'b', 'c']));
    }


    public function testGetFirstLevel(): void
    {
        $data = ['a' => ['b' => 1]];
        $this->assertSame(['b' => 1], Arrays::get($data, ['a']));
    }


    public function testGetMissingKeyReturnsNull(): void
    {
        $data = ['a' => ['b' => 1]];
        $this->assertNull(Arrays::get($data, ['a', 'x']));
        $this->assertNull(Arrays::get($data, ['z']));
    }


    public function testGetNullArrayReturnsNull(): void
    {
        $this->assertNull(Arrays::get(null, ['a']));
    }


    public function testGetNonArrayMidNodeReturnsNull(): void
    {
        $this->assertNull(Arrays::get(['a' => 'string'], ['a', 'b']));
    }


    public function testPathSlashDelimited(): void
    {
        $data = ['db' => ['host' => 'localhost', 'port' => 3306]];
        $this->assertSame('localhost', Arrays::path($data, 'db/host'));
        $this->assertNull(Arrays::path($data, 'db/name'));
    }


    public function testPathEmpty(): void
    {
        $this->assertNull(Arrays::path(['a' => 1], ''));
    }


    public function testPathSeparatorNotPresent(): void
    {
        $this->assertSame(1, Arrays::path(['a' => 1], 'a', '/'));
    }

}
