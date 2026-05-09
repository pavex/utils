<?php

namespace Pavex\Utils;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Arrays
{


    /** Returns a value from a nested array by a sequence of keys. Returns null if any key is missing. */
    public static function get(?array $array, array $keys): mixed
    {
        if (!$array) {
            return null;
        }

        $v = $array;
        foreach ($keys as $k) {
            if (!isset($v[$k])) {
                return null;
            }
            $v = $v[$k];
        }

        return $v;
    }


    /** Returns a value from a nested array by a slash-delimited path string. */
    public static function path(?array $array, string $path, string $separator = '/'): mixed
    {
        return self::get($array, explode($separator, $path));
    }


}
