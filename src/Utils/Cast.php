<?php

namespace Pavex\Utils;

use Closure;


/**
 * Object casting utilities.
 *
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Cast
{


    /**
     * Copies matching keys from $source array to $target object properties.
     * Simplified alternative to object() that works directly with associative arrays.
     */
    public static function assocArray(array $source, object $target, ?Closure $filter = null): object
    {
        foreach ($source as $k => $v) {
            if (property_exists($target, $k)) {
                $target->{$k} = $filter ? $filter($k, $v) : $v;
            }
        }
        return $target;
    }


    /**
     * Copies matching properties from $source into $target.
     * Only properties that exist on $target are written.
     * An optional $filter closure receives ($key, $value) and returns the value to store.
     */
    public static function object(object $source, object $target, ?Closure $filter = null): object
    {
        foreach ($source as $k => $v) {
            if (property_exists($target, $k)) {
                $target->{$k} = $filter ? $filter($k, $v) : (is_object($v) ? clone $v : $v);
            }
        }
        return $target;
    }


    /**
     * Creates a new instance of $class_name and copies matching properties from $source into it.
     */
    public static function objectClass(object $source, string $class_name): object
    {
        return self::object($source, new $class_name);
    }


}
