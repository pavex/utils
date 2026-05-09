<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\Html;

class HtmlTest extends TestCase
{

    public function testCreateDom(): void
    {
        $dom = [
            ['div', ['class' => 'test'], 'Hello'],
            ['span', [], 'World'],
        ];

        $html = (string) Html::createDom($dom);
        $this->assertStringContainsString('<div class="test">Hello</div>', $html);
        $this->assertStringContainsString('<span>World</span>', $html);
    }


    public function testPicture(): void
    {
        $sources = [
            ['srcset' => 'img.webp', 'type' => 'image/webp'],
        ];
        $img = ['src' => 'img.jpg', 'alt' => 'test'];

        $html = (string) Html::picture($sources, $img);
        $this->assertStringContainsString('<picture>', $html);
        $this->assertStringContainsString('<source srcset="img.webp" type="image/webp">', $html);
        $this->assertStringContainsString('<img src="img.jpg" alt="test">', $html);
    }

}
