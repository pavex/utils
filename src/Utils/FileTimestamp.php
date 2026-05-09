<?php

namespace Pavex\Utils;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class FileTimestamp
{


    /** Returns the path to the current server script. */
    private static function getServerScriptPath(): string
    {
        return $_SERVER['SCRIPT_FILENAME'] ?? '';
    }


    /** Returns the modification time of a file relative to the script path. */
    public static function fromSrc(string $src): ?int
    {
        $filename = dirname(self::getServerScriptPath()) . $src;
        $file_time = @filemtime($filename);

        return $file_time ?: null;
    }


}
