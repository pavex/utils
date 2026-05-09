<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Lock;

class LockTest extends TestCase
{

    protected function setUp(): void
    {
        Lock::$tempdir = sys_get_temp_dir();
        Lock::unlock('test_lock');
    }


    public function testLockUnlock(): void
    {
        $this->assertFalse(Lock::isLocked('test_lock'));
        Lock::lock('test_lock');
        $this->assertTrue(Lock::isLocked('test_lock'));
        Lock::unlock('test_lock');
        $this->assertFalse(Lock::isLocked('test_lock'));
    }


    public function testExpiration(): void
    {
        Lock::lock('test_lock');
        $this->assertTrue(Lock::isLocked('test_lock', 3600));
        $this->assertFalse(Lock::isLocked('test_lock', -1));
    }

}
