<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Map;

class MapTest extends TestCase
{

    public function testSet(): void
    {
        $map = new Map();
        $map->set('key', 'value');
        $this->assertSame('value', $map->key);
    }


    public function testSetOverwrites(): void
    {
        $map = new Map();
        $map->set('key', 'first');
        $map->set('key', 'second');
        $this->assertSame('second', $map->key);
    }


    public function testAddConcatenates(): void
    {
        $map = new Map();
        $map->add('text', 'Hello');
        $map->add('text', ' World');
        $this->assertSame('Hello World', $map->text);
    }


    public function testAddInitializesEmpty(): void
    {
        $map = new Map();
        $map->add('text', 'first');
        $this->assertSame('first', $map->text);
    }


    public function testPushAccumulates(): void
    {
        $map = new Map();
        $map->push('items', 'a');
        $map->push('items', 'b');
        $map->push('items', 'c');
        $this->assertSame(['a', 'b', 'c'], $map->items);
    }


    public function testPushInitializesArray(): void
    {
        $map = new Map();
        $map->push('list', 'x');
        $this->assertIsArray($map->list);
        $this->assertCount(1, $map->list);
    }


    public function testToAssocArray(): void
    {
        $map = new Map();
        $map->set('x', 1);
        $map->set('y', 2);
        $arr = $map->toAssocArray();

        $this->assertIsArray($arr);
        $this->assertSame(1, $arr['x']);
        $this->assertSame(2, $arr['y']);
    }

}
