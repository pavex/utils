<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Format;

class FormatTest extends TestCase
{

    public function testFilesize(): void
    {
        $this->assertSame('0.00 B', Format::filesize(0));
        $this->assertSame('1.00 KB', Format::filesize(1024));
        $this->assertSame('1.00 MB', Format::filesize(1024 * 1024));
        $this->assertSame('1.50 KB', Format::filesize(1536));
    }


    public function testBytesPerSecond(): void
    {
        $this->assertSame('1.00 KB/s', Format::bytesPerSecond(1024, 1));
        $this->assertSame('512.00 B/s', Format::bytesPerSecond(1024, 2));
        $this->assertSame('10.00 B/s', Format::bytesPerSecond(10, 0));
    }


    public function testSeconds(): void
    {
        $this->assertSame('1.500s', Format::seconds(1.5));
        $this->assertSame('5.000ms', Format::seconds(0.005));
    }


    public function testOnoff(): void
    {
        $this->assertSame('ON', Format::onoff(true));
        $this->assertSame('OFF', Format::onoff(false));
    }


    public function testYesno(): void
    {
        $this->assertSame('YES', Format::yesno(true));
        $this->assertSame('NO', Format::yesno(false));
    }


    public function testTruefalse(): void
    {
        $this->assertSame('true', Format::truefalse(true));
        $this->assertSame('false', Format::truefalse(false));
    }


    public function testEnableddisabled(): void
    {
        $this->assertSame('enabled', Format::enableddisabled(true));
        $this->assertSame('disabled', Format::enableddisabled(false));
    }


    public function testRows(): void
    {
        $this->assertSame('1 row', Format::rows(1));
        $this->assertSame('2 rows', Format::rows(2));
        $this->assertSame('0 rows', Format::rows(0));
    }


    public function testRowsPerSecond(): void
    {
        $this->assertSame('10 rows/s', Format::rowsPerSecond(10, 1));
        $this->assertSame('5 rows/s', Format::rowsPerSecond(10, 2));
    }


    public function testQueries(): void
    {
        $this->assertSame('5 query(s)', Format::queries(5));
    }


    public function testQueriesPerSecond(): void
    {
        $this->assertSame('10 query(s)/s', Format::queriesPerSecond(10, 1));
    }

}
