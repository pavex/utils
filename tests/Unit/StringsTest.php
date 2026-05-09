<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Strings;

class StringsTest extends TestCase
{

    public function testKeywordBasic(): void
    {
        $this->assertSame('hello_world', Strings::keyword('Hello World'));
    }


    public function testKeywordDiacritics(): void
    {
        $this->assertSame('zlutoucky_kun', Strings::keyword('Žluťoučký kůň'));
    }


    public function testKeywordCustomSeparator(): void
    {
        $this->assertSame('hello-world', Strings::keyword('Hello World', '-'));
    }


    public function testKeywordSpecialCharsOnly(): void
    {
        $this->assertSame('', Strings::keyword('!@#$%^'));
    }


    public function testKeywordEmpty(): void
    {
        $this->assertSame('', Strings::keyword(''));
    }


    public function testKeywordMultiByte(): void
    {
        $this->assertSame('cervena_ruze', Strings::keyword('Červená růže'));
    }


    public function testTruncatedKeywordShortensCorrectly(): void
    {
        $result = Strings::truncatedKeyword('This Is A Very Long Title That Should Be Truncated', 12);
        $this->assertSame(12, strlen($result));
    }


    public function testTruncatedKeywordDoesNotTruncateShortString(): void
    {
        $this->assertSame('abc', Strings::truncatedKeyword('abc', 20));
    }


    public function testTruncatedKeywordZeroLenReturnsFullKeyword(): void
    {
        $result = Strings::truncatedKeyword('Some Long Title Here', 0);
        $this->assertGreaterThan(12, strlen($result));
    }

}
