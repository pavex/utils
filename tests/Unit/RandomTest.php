<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Random;

class RandomTest extends TestCase
{

    public function testCreateNumberFourDigits(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $n = Random::createNumber(4);
            $this->assertGreaterThanOrEqual(1000, $n);
            $this->assertLessThanOrEqual(9999, $n);
        }
    }


    public function testCreateNumberOneDigitNeverZero(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $n = Random::createNumber(1);
            $this->assertGreaterThanOrEqual(1, $n);
            $this->assertLessThanOrEqual(9, $n);
        }
    }


    public function testCreateStringCorrectLength(): void
    {
        $this->assertSame(32, strlen(Random::createString(32)));
        $this->assertSame(10, strlen(Random::createString(10)));
    }


    public function testCreateStringAlphanumericOnly(): void
    {
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]+$/', Random::createString(32));
    }


    public function testCreateNumberThrowsForTooLong(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Random::createNumber(19);
    }


    public function testCreateNumberThrowsForZero(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Random::createNumber(0);
    }

}
