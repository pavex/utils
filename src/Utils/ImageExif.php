<?php

namespace Pavex\Utils;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class ImageExif
{


    /** Reads EXIF data from an image source. */
    public static function read(?string $source = null): ?array
    {
        if (function_exists('exif_read_data')) {
            return exif_read_data($source) ?: null;
        }

        return null;
    }


}
