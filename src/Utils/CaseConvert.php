<?php

namespace Pavex\Utils;


/**
 * Case conversion utilities.
 *
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class CaseConvert
{


    /** Converts CamelCase to snake_case. */
    public static function toSnakeCase(string $str): string
    {
        return strtolower(preg_replace('/\B([A-Z])/', '_$1', $str));
    }


    /** Converts CamelCase to kebab-case. */
    public static function toKebabCase(string $str): string
    {
        return strtolower(preg_replace('/\B([A-Z])/', '-$1', $str));
    }


    /** Converts snake_case (or any separator-delimited string) to camelCase. */
    public static function toCamelCase(string $input, string $separator = '_'): string
    {
        return lcfirst(str_replace($separator, '', ucwords($input, $separator)));
    }


}
