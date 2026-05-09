<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Hash;

class HashTest extends TestCase
{

    public function testShortLength(): void
    {
        $this->assertSame(8, strlen(Hash::short('test')));
        $this->assertSame(16, strlen(Hash::short('test', 16)));
        $this->assertSame(100, strlen(Hash::short('test', 100)));
    }


    public function testShortIsDeterministic(): void
    {
        $this->assertSame(Hash::short('input'), Hash::short('input'));
    }


    public function testShortIsDifferentForDifferentInput(): void
    {
        $this->assertNotSame(Hash::short('input1'), Hash::short('input2'));
    }


    public function testDeterministicString(): void
    {
        $h1 = Hash::deterministicString('test', 10);
        $h2 = Hash::deterministicString('test', 10);
        $h3 = Hash::deterministicString('other', 10);

        $this->assertSame(10, strlen($h1));
        $this->assertSame($h1, $h2);
        $this->assertNotSame($h1, $h3);
        $this->assertMatchesRegularExpression('/^[a-zA-Z]+$/', $h1);
    }

}
