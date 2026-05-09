<?php

namespace Pavex\Utils;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Format
{

    const FILESIZE_PATTERN = '%0.2f%s';
    const FILESIZE_TRANSFER_SPEED = '%0.2f%s/s';
    const TIME_IN_SECONDS = '%0.3fs';
    const TIME_IN_MICROSECONDS = '%0.3fms';
    const PLURAL = 's';
    const ROWS = '%d row%s';
    const ROWS_PER_SECOND = '%d row%s/s';
    const QUERIES = '%d query(s)';
    const QUERIES_PER_SECOND = '%d query(s)/s';

    public static array $filesize_units = ['B', 'KB', 'MB', 'GB', 'TB'];


    /** Formats bytes to human-readable format (KB, MB, GB, ...). */
    public static function filesize(int $size, string $pattern = self::FILESIZE_PATTERN): string
    {
        $power = $size > 0 ? floor(log($size, 1024)) : 0;
        return sprintf($pattern, $size / pow(1024, $power),
            isset(self::$filesize_units[$power]) ? ' ' . self::$filesize_units[$power] : null
        );
    }


    /** Formats data transfer speed. */
    public static function bytesPerSecond(int $bytes, float $time = 0): string
    {
        $bytes = $time > 0 ? $bytes / $time : $bytes;
        return self::filesize((int) $bytes, self::FILESIZE_TRANSFER_SPEED);
    }


    /** Formats time in seconds or milliseconds. */
    public static function seconds(float $seconds, string $pattern = self::TIME_IN_SECONDS): string
    {
        if ($seconds < 0.01) {
            return sprintf(self::TIME_IN_MICROSECONDS, $seconds * 1000);
        }
        return sprintf($pattern, $seconds);
    }


    /** Returns ON/OFF string based on boolean. */
    public static function onoff(bool $on_off): string
    {
        return $on_off ? 'ON' : 'OFF';
    }


    /** Returns YES/NO string based on boolean. */
    public static function yesno(bool $yes_no): string
    {
        return $yes_no ? 'YES' : 'NO';
    }


    /** Returns true/false string based on boolean. */
    public static function truefalse(bool $true_false): string
    {
        return $true_false ? 'true' : 'false';
    }


    /** Returns enabled/disabled string based on boolean. */
    public static function enableddisabled(bool $enabled_disabled): string
    {
        return $enabled_disabled ? 'enabled' : 'disabled';
    }


    /** Formats a number of rows with optional plural suffix. */
    public static function rows(int $rows): string
    {
        return sprintf(self::ROWS, $rows, $rows !== 1 ? self::PLURAL : '');
    }


    /** Formats row processing speed. */
    public static function rowsPerSecond(int $rows, float $time = 0): string
    {
        $rows = $time > 0 ? $rows / $time : $rows;
        return sprintf(self::ROWS_PER_SECOND, $rows, $rows !== 1 ? self::PLURAL : '');
    }


    /** Formats a number of queries. */
    public static function queries(int $queries): string
    {
        return sprintf(self::QUERIES, $queries);
    }


    /** Formats query processing speed. */
    public static function queriesPerSecond(int $queries): string
    {
        return sprintf(self::QUERIES_PER_SECOND, $queries);
    }


}
