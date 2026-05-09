<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\FilterVar;
use InvalidArgumentException;

class FilterVarTest extends TestCase
{

    // -- true ----------------------------------------------------------------

    public function testTruePassesForTrue(): void
    {
        FilterVar::true(true);
        $this->addToAssertionCount(1);
    }


    public function testTrueThrowsForFalse(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::true(false);
    }


    public function testTrueThrowsForNull(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::true(null);
    }


    // -- positiveUnsignedInteger ---------------------------------------------

    public function testPositiveIntPasses(): void
    {
        FilterVar::positiveUnsignedInteger(1);
        FilterVar::positiveUnsignedInteger(PHP_INT_MAX);
        $this->addToAssertionCount(1);
    }


    public function testPositiveIntThrowsForZero(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::positiveUnsignedInteger(0);
    }


    public function testPositiveIntThrowsForNegative(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::positiveUnsignedInteger(-1);
    }


    public function testPositiveIntThrowsForNull(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::positiveUnsignedInteger(null);
    }


    // -- notEmpty ------------------------------------------------------------

    public function testNotEmptyPasses(): void
    {
        FilterVar::notEmpty('hello');
        $this->addToAssertionCount(1);
    }


    public function testNotEmptyThrowsForEmptyString(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::notEmpty('');
    }


    public function testNotEmptyThrowsForNull(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::notEmpty(null);
    }


    // -- date ----------------------------------------------------------------

    public function testDatePassesForValidDate(): void
    {
        FilterVar::date('2025-01-15');
        $this->addToAssertionCount(1);
    }


    public function testDateThrowsForInvalidRealDate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::date('2025-02-30'); // February 30th doesn't exist
    }


    public function testDateThrowsForInvalidMonth(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::date('2025-13-01');
    }


    public function testDateThrowsForWrongFormat(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::date('15-01-2025');
    }


    public function testDateThrowsForText(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::date('not-a-date');
    }


    // -- email ---------------------------------------------------------------

    public function testEmailPassesForValid(): void
    {
        FilterVar::email('user@example.com');
        $this->addToAssertionCount(1);
    }


    public function testEmailThrowsForMissingAt(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::email('invalid');
    }


    public function testEmailThrowsForMissingTld(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::email('user@domain');
    }


    // -- phone ---------------------------------------------------------------

    public function testPhonePassesForNonEmpty(): void
    {
        FilterVar::phone('+420123456789');
        FilterVar::phone('00420123456789');
        $this->addToAssertionCount(1);
    }


    public function testPhoneThrowsForEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::phone('');
    }


    public function testPhoneThrowsForNull(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FilterVar::phone(null);
    }


    // -- custom error message ------------------------------------------------

    public function testCustomErrorMessage(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Custom error');
        FilterVar::notEmpty('', 'Custom error');
    }

}
