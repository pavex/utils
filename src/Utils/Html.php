<?php

namespace Pavex\Utils;

use Nette;


/**
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class Html extends Nette\Utils\Html
{


    /**
     * Builds a compound HTML element from a DOM descriptor array.
     * Each item: [$tag, $attrs, $contents = ''] — $contents is optional.
     */
    public static function createDom(array $dom): self
    {
        $el = self::el();
        foreach ($dom as $item) {
            [$tag, $attrs, $contents] = array_pad($item, 3, '');
            $child = self::el($tag, $attrs);
            if (!empty($contents)) {
                $child->setHtml($contents);
            }
            $el->addHtml($child);
        }
        return $el;
    }


    /**
     * Generates a universal <picture> element.
     *
     * @param array $sources Array of attributes for <source> elements
     * @param array $img     Attributes for the <img> element
     */
    public static function picture(array $sources, array $img): self
    {
        $picture = self::el('picture');
        foreach ($sources as $source) {
            $picture->addHtml(self::el('source', $source));
        }
        $picture->addHtml(self::el('img', $img));
        return $picture;
    }


}
