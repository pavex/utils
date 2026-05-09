<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Record;

class RecordTest extends TestCase
{

    public function testFromAssocArray(): void
    {
        $data = ['name' => 'John', 'age' => 30];
        $record = TestRecord::fromAssocArray($data);

        $this->assertSame('John', $record->name);
        $this->assertSame(30, $record->age);
    }


    public function testFromObject(): void
    {
        $source = (object) ['name' => 'Jane', 'age' => 25];
        $record = TestRecord::fromObject($source);

        $this->assertSame('Jane', $record->name);
        $this->assertSame(25, $record->age);
    }

}

class TestRecord extends Record
{
    public $name;
    public $age;
}
