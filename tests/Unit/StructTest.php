<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Struct;

class StructTest extends TestCase
{

    // -- fromAssocArray ------------------------------------------------------

    public function testFromAssocArrayTopLevel(): void
    {
        $s = Struct::fromAssocArray(['name' => 'Pavel', 'age' => 30]);
        $this->assertSame('Pavel', $s->name);
        $this->assertSame(30, $s->age);
    }


    public function testFromAssocArrayRecursive(): void
    {
        $s = Struct::fromAssocArray(['address' => ['city' => 'Brno', 'zip' => '60200']]);
        $this->assertInstanceOf(Struct::class, $s->address);
        $this->assertSame('Brno', $s->address->city);
    }


    public function testFromAssocArrayListStaysArray(): void
    {
        $s = Struct::fromAssocArray(['tags' => ['php', 'web']]);
        $this->assertIsArray($s->tags);
        $this->assertSame(['php', 'web'], $s->tags);
    }


    // -- static get ----------------------------------------------------------

    public function testGetDeep(): void
    {
        $s = Struct::fromAssocArray(['a' => ['b' => ['c' => 42]]]);
        $this->assertSame(42, Struct::get($s, ['a', 'b', 'c']));
    }


    public function testGetMissingReturnsNull(): void
    {
        $s = Struct::fromAssocArray(['a' => ['b' => 1]]);
        $this->assertNull(Struct::get($s, ['a', 'x']));
    }


    // -- static path ---------------------------------------------------------

    public function testPathFound(): void
    {
        $s = Struct::fromAssocArray(['a' => ['b' => ['c' => 42]]]);
        $this->assertSame(42, Struct::path($s, 'a/b/c'));
    }


    public function testPathMissingReturnsNull(): void
    {
        $s = Struct::fromAssocArray(['a' => ['b' => 1]]);
        $this->assertNull(Struct::path($s, 'a/b/z'));
    }


    public function testGetEmptyKeysReturnsStruct(): void
    {
        $s = Struct::fromAssocArray(['a' => 1]);
        $this->assertSame($s, Struct::get($s, []));
    }


    public function testPathEmptyReturnsNull(): void
    {
        $s = Struct::fromAssocArray(['a' => 1]);
        $this->assertNull(Struct::path($s, ''));
    }


    // -- __get ---------------------------------------------------------------

    public function testUndefinedPropertyReturnsNull(): void
    {
        $s = Struct::fromAssocArray(['x' => 1]);
        $this->assertNull($s->nonexistent);
    }


    // -- find (instance method) ----------------------------------------------

    public function testFindByStringKey(): void
    {
        $s = Struct::fromAssocArray(['foo' => 'bar']);
        $this->assertSame('bar', $s->find('foo'));
    }


    public function testFindByArrayKeys(): void
    {
        $s = Struct::fromAssocArray(['a' => ['b' => 'deep']]);
        $this->assertSame('deep', $s->find(['a', 'b']));
    }


    public function testFindMissingReturnsNull(): void
    {
        $s = Struct::fromAssocArray(['x' => 1]);
        $this->assertNull($s->find('missing'));
    }

}
