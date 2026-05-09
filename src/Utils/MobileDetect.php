<?php

namespace Pavex\Utils;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class MobileDetect
{


    /** Returns the current User-Agent string. */
    public static function userAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }


    /** Returns true if the device is mobile. */
    public static function isMobile(?string $user_agent = null): bool
    {
        return preg_match('/mobile|android/i', self::userAgent()) !== 0;
    }


}
