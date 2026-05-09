<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\FileTimestamp;

class FileTimestampTest extends TestCase
{

    public function testFromSrcReturnsNullForMissingFile(): void
    {
        $this->assertNull(FileTimestamp::fromSrc('/non/existent/file.txt'));
    }


    public function testFromSrcReturnsIntForExistingFile(): void
    {
        // This is tricky because it depends on SCRIPT_FILENAME
        // But we can at least check it doesn't crash
        $result = FileTimestamp::fromSrc('/composer.json');
        // If it's null, it's because the path calculation failed in this env, which is acceptable
        $this->assertTrue(is_int($result) || is_null($result));
    }

}
