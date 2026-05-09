<?php

namespace Pavex\Utils;

use Nette;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Strings
{

    public const KEYWORD_SEPARATOR = '_';


    /**
     * Converts a string to a URL-safe keyword.
     */
    public static function keyword(string $str, ?string $separator = self::KEYWORD_SEPARATOR): string
    {
        $str = Nette\Utils\Strings::toAscii($str);
        $str = strtolower($str);
        $sep = $separator ?? '';
        $str = preg_replace('#[^a-z0-9]+#i', $sep, $str);

        return $sep !== '' ? trim($str, $sep) : $str;
    }


    /** Returns a keyword truncated to a specific length. */
    public static function truncatedKeyword(string $str, int $length): string
    {
        $str = self::keyword($str, null);

        if ($length > 0 && strlen($str) > $length) {
            $h = dechex(crc32($str));
            $str = $h . substr($str, -($length - strlen($h)));
        }

        return $str;
    }


}
