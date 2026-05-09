<?php

namespace Pavex\Utils;

use StdClass;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Map extends StdClass
{


    /** Sets a value in the map. */
    public function set(string $k, mixed $v): void
    {
        $this->{$k} = $v;
    }


    /** Appends a string value to a key. */
    public function add(string $k, mixed $v): void
    {
        if (!isset($this->{$k})) {
            $this->{$k} = '';
        }
        $this->{$k} .= (string) $v;
    }


    /** Pushes a value to an array at a key. */
    public function push(string $k, mixed $v): void
    {
        if (!isset($this->{$k})) {
            $this->{$k} = [];
        }
        $this->{$k}[] = $v;
    }


    /** Returns the map as an associative array. */
    public function toAssocArray(): array
    {
        return (array) $this;
    }


}
