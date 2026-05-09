<?php

namespace Pavex\Utils;

use InvalidArgumentException;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class FilterVar
{


    /** Validates that a value is true. */
    public static function true(?bool $value, string $error_message = null): void
    {
        if ($value !== true) {
            throw new InvalidArgumentException($error_message ?: 'Invalid value.');
        }
    }


    /** Validates that a value is a positive unsigned integer. */
    public static function positiveUnsignedInteger(?int $value, string $error_message = null): void
    {
        if (!($value > 0)) {
            throw new InvalidArgumentException($error_message ?: 'Invalid value.');
        }
    }


    /** Validates that a string is not empty. */
    public static function notEmpty(?string $value, string $error_message = null): void
    {
        if (empty($value)) {
            throw new InvalidArgumentException($error_message ?: 'Invalid value.');
        }
    }


    /** Validates that a string is a valid date (Y-m-d). */
    public static function date(?string $value, string $error_message = null): void
    {
        $d = \DateTime::createFromFormat('Y-m-d', (string) $value);

        if (!$d || $d->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException($error_message ?: sprintf('Invalid date `%s`', $value));
        }
    }


    /** Validates that a string is a valid email address. */
    public static function email(?string $value, string $error_message = null): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException($error_message ?: 'Invalid email.');
        }
    }


    /** Validates that a string is a valid phone number (not empty). */
    public static function phone(?string $value, string $error_message = null): void
    {
        if (empty($value)) {
            throw new InvalidArgumentException($error_message ?: 'Invalid phone.');
        }
    }


}
