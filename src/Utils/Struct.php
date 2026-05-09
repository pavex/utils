<?php

namespace Pavex\Utils;

use StdClass;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Struct extends StdClass
{


    /** Builds a Struct from an associative array. */
    public static function fromAssocArray(array $array): self
    {
        $o = new self;
        foreach ($array as $k => $v) {
            $o->{$k} = is_array($v) && !array_is_list($v) ? self::fromAssocArray($v) : $v;
        }

        return $o;
    }


    /** Returns a value from the struct by a sequence of property keys. */
    public static function get(object $struct, array $keys): mixed
    {
        $v = $struct;
        foreach ($keys as $k) {
            if (!isset($v->{$k})) {
                return null;
            }
            $v = $v->{$k};
        }

        return $v;
    }


    /** Returns a value from the struct by a slash-delimited path string. */
    public static function path(object $struct, string $path, string $separator = '/'): mixed
    {
        return self::get($struct, explode($separator, $path));
    }


    /** Returns null for non-existent properties. */
    public function __get(string $name): null
    {
        return null;
    }


    /** Returns a value by a string key or array of keys. */
    public function find(string|array $keys): mixed
    {
        return self::get($this, is_array($keys) ? $keys : [$keys]);
    }


}
