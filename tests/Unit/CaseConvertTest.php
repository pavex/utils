<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\CaseConvert;

class CaseConvertTest extends TestCase
{

    // -- toSnakeCase ---------------------------------------------------------

    public function testToSnakeCaseBasic(): void
    {
        $this->assertSame('my_class_name', CaseConvert::toSnakeCase('MyClassName'));
    }


    public function testToSnakeCaseSingleWord(): void
    {
        $this->assertSame('hello', CaseConvert::toSnakeCase('Hello'));
    }


    public function testToSnakeCaseAlreadyLower(): void
    {
        $this->assertSame('hello', CaseConvert::toSnakeCase('hello'));
    }


    // -- toKebabCase ---------------------------------------------------------

    public function testToKebabCaseBasic(): void
    {
        $this->assertSame('my-class-name', CaseConvert::toKebabCase('MyClassName'));
    }


    public function testToKebabCaseSingleWord(): void
    {
        $this->assertSame('hello', CaseConvert::toKebabCase('Hello'));
    }


    // -- toCamelCase ---------------------------------------------------------

    public function testToCamelCaseSnake(): void
    {
        $this->assertSame('myClassName', CaseConvert::toCamelCase('my_class_name'));
    }


    public function testToCamelCaseSingleWord(): void
    {
        $this->assertSame('hello', CaseConvert::toCamelCase('hello'));
    }


    public function testToCamelCaseCustomSeparator(): void
    {
        $this->assertSame('myClassName', CaseConvert::toCamelCase('my-class-name', '-'));
    }


    // -- symmetry ------------------------------------------------------------

    public function testSnakeAndKebabProduceDifferentOutput(): void
    {
        $this->assertNotSame(
            CaseConvert::toSnakeCase('MyClass'),
            CaseConvert::toKebabCase('MyClass')
        );
    }

}
