<?php

namespace Pavex\Utils;


/**
 * Simple file-based process lock.
 *
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Lock
{

    const DEFAULT_LOCK_NAME = 'lock';
    const DEFAULT_LOCK_EXPIRATION = 3600;

    public static ?string $tempdir = null;


    /** Returns the full path to the lock file. */
    private static function getFilename(string $name): string
    {
        $tempdir = self::$tempdir ?: sys_get_temp_dir();

        return $tempdir . DIRECTORY_SEPARATOR . $name;
    }


    /** Creates a lock file. */
    public static function lock(string $name = self::DEFAULT_LOCK_NAME): void
    {
        @file_put_contents(self::getFilename($name), '');
    }


    /** Removes the lock file. */
    public static function unlock(string $name = self::DEFAULT_LOCK_NAME): void
    {
        @unlink(self::getFilename($name));
    }


    /**
     * Returns true when the lock file exists and has not yet expired.
     */
    public static function isLocked(string $name = self::DEFAULT_LOCK_NAME, int $expiration = self::DEFAULT_LOCK_EXPIRATION): bool
    {
        $filename = self::getFilename($name);
        $file_time = @filemtime($filename);

        if ($file_time === false) {
            return false;
        }

        return ($file_time + $expiration) >= time();
    }


}
