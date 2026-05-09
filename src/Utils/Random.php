<?php

namespace Pavex\Utils;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Random
{


    /** Generates a random integer with the given number of digits. */
    public static function createNumber(int $length): int
    {
        if ($length <= 0 || $length > 18) {
            throw new \InvalidArgumentException('Length must be between 1 and 18.');
        }

        $result = '';
        for ($i = 0; $i < $length; $i++) {
            $result .= mt_rand($i === 0 ? 1 : 0, 9);
        }

        return intval($result);
    }


    /** Generates a cryptographically random alphanumeric string of the given length. */
    public static function createString(int $length = 32): string
    {
        $chars = Hash::ALPHA;
        $charset_len = strlen($chars);
        $str = '';

        for ($i = 0; $i < $length; $i++) {
            $str .= $chars[random_int(0, $charset_len - 1)];
        }

        return $str;
    }


}
