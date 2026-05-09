<?php

namespace Pavex\Utils;

use Closure;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Record
{


    /** Creates a new record instance and copies properties from an associative array. */
    public static function fromAssocArray(array $array, ?Closure $filter = null): static
    {
        return Cast::assocArray($array, new static, $filter);
    }


    /** Creates a new record instance and copies properties from an object. */
    public static function fromObject(object $object, ?Closure $filter = null): static
    {
        return Cast::object($object, new static, $filter);
    }


}
