<?php

namespace Pavex\Utils;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Hash
{

    const ALPHA = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';


    /**
     * Generates a short URL-safe hash from $input.
     * (c) Roy Tanck, 2021 — https://roytanck.com/2021/10/17/generating-short-hashes-in-php/
     */
    public static function short(string $input, int $length = 8): string
    {
        $hash = '';
        $salt = '';

        while (strlen($hash) < $length) {
            $chunk = base64_encode(hash('sha256', $input . $salt, true));
            $chunk = preg_replace('/[\W_]+/u', '', $chunk);
            $hash .= $chunk;
            $salt .= '.';
        }

        return substr($hash, 0, $length);
    }


    /** Returns a CRC32 hash of a file as a string. */
    public static function fileCrc32(string $filename): string
    {
        return sprintf('%u', hexdec(hash_file('crc32b', $filename)));
    }


    /** Generates a deterministic alphabetic string from $input without randomness. */
    public static function deterministicString(string $input, int $length = 8): string
    {
        $hash = hash('sha256', (string) $input);
        $base64 = base64_encode(hex2bin($hash));
        $result = preg_replace('/[^a-zA-Z]/', '', $base64);

        while (strlen($result) < $length) {
            $hash = hash('sha256', $hash);
            $base64 = base64_encode(hex2bin($hash));
            $result .= preg_replace('/[^a-zA-Z]/', '', $base64);
        }

        return substr($result, 0, $length);
    }


}
