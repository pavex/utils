<?php

namespace Pavex\Utils;

use StdClass;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class UnstrictClass extends StdClass
{


    /** Always returns null for any property access. */
    public function __get(string $name): null
    {
        return null;
    }


}
