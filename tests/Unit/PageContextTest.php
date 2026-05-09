<?php

namespace Pavex\Utils\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Pavex\Utils\PageContext;

class PageContextTest extends TestCase
{

    // -- data properties -----------------------------------------------------

    public function testDefaultValues(): void
    {
        $ctx = new PageContext();
        $this->assertSame('utf-8', $ctx->charset);
        $this->assertNull($ctx->lang);
        $this->assertNull($ctx->title);
        $this->assertNull($ctx->description);
        $this->assertNull($ctx->keywords);
        $this->assertNull($ctx->canonical);
    }


    public function testDataPropertiesAssignable(): void
    {
        $ctx = new PageContext();
        $ctx->title       = 'Test Page';
        $ctx->description = 'A description';
        $ctx->lang        = 'cs';
        $ctx->charset     = 'utf-8';

        $this->assertSame('Test Page',     $ctx->title);
        $this->assertSame('A description', $ctx->description);
        $this->assertSame('cs',            $ctx->lang);
    }


    // -- js / css ------------------------------------------------------------

    public function testJsRegistersScriptInHeaderDom(): void
    {
        $ctx = new PageContext();
        $ctx->js('app.js');

        $dom = $ctx->getHeaderDom();
        $this->assertCount(1, $dom);
        $this->assertSame('script',  $dom[0][0]);
        $this->assertSame('app.js',  $dom[0][1]['src']);
        $this->assertTrue($dom[0][1]['defer']);
    }


    public function testJsDeferFalse(): void
    {
        $ctx = new PageContext();
        $ctx->js('app.js', false);

        $dom = $ctx->getHeaderDom();
        $this->assertNull($dom[0][1]['defer']);
    }


    public function testCssRegistersLinkInHeaderDom(): void
    {
        $ctx = new PageContext();
        $ctx->css('app.css');

        $dom = $ctx->getHeaderDom();
        $this->assertCount(1, $dom);
        $this->assertSame('link',       $dom[0][0]);
        $this->assertSame('stylesheet', $dom[0][1]['rel']);
        $this->assertSame('app.css',    $dom[0][1]['href']);
        $this->assertSame('all',        $dom[0][1]['media']);
    }


    public function testCssCustomMedia(): void
    {
        $ctx = new PageContext();
        $ctx->css('print.css', 'print');

        $dom = $ctx->getHeaderDom();
        $this->assertSame('print', $dom[0][1]['media']);
    }


    // -- addHeaderElement / addBodyElement -----------------------------------

    public function testAddHeaderElement(): void
    {
        $ctx = new PageContext();
        $ctx->addHeaderElement(['meta', ['name' => 'robots', 'content' => 'noindex']]);

        $dom = $ctx->getHeaderDom();
        $this->assertCount(1, $dom);
        $this->assertSame('meta', $dom[0][0]);
    }


    public function testAddBodyElement(): void
    {
        $ctx = new PageContext();
        $ctx->addBodyElement(['script', ['src' => 'analytics.js'], '']);

        $dom = $ctx->getBodyDom();
        $this->assertCount(1, $dom);
        $this->assertSame('script', $dom[0][0]);
    }


    // -- order preserved -----------------------------------------------------

    public function testHeaderDomOrderPreserved(): void
    {
        $ctx = new PageContext();
        $ctx->css('first.css');
        $ctx->js('second.js');
        $ctx->addHeaderElement(['meta', ['name' => 'third']]);

        $dom = $ctx->getHeaderDom();
        $this->assertSame('link',   $dom[0][0]);
        $this->assertSame('script', $dom[1][0]);
        $this->assertSame('meta',   $dom[2][0]);
    }


    // -- body classes --------------------------------------------------------

    public function testGetBodyClassesEmpty(): void
    {
        $ctx = new PageContext();
        $this->assertSame('', $ctx->getBodyClasses());
    }


    public function testGetBodyClassesJoined(): void
    {
        $ctx = new PageContext();
        $ctx->addBodyClass('page-home');
        $ctx->addBodyClass('dark-mode');
        $this->assertSame('page-home dark-mode', $ctx->getBodyClasses());
    }


    public function testGetBodyClassAttrEmpty(): void
    {
        $ctx = new PageContext();
        $this->assertSame('', $ctx->getBodyClassAttr());
    }


    public function testGetBodyClassAttrWithClasses(): void
    {
        $ctx = new PageContext();
        $ctx->addBodyClass('page-home');
        $this->assertSame(' class="page-home"', $ctx->getBodyClassAttr());
    }


    // -- render methods ------------------------------------------------------

    public function testCreateHeaderElementsReturnsString(): void
    {
        $ctx = new PageContext();
        $ctx->js('app.js');
        $ctx->css('app.css');
        $html = $ctx->createHeaderElements();

        $this->assertIsString($html);
        $this->assertStringContainsString('app.js',  $html);
        $this->assertStringContainsString('app.css', $html);
    }


    public function testCreateBodyElementsReturnsString(): void
    {
        $ctx = new PageContext();
        $ctx->addBodyElement(['div', ['id' => 'modal'], '']);
        $html = $ctx->createBodyElements();

        $this->assertIsString($html);
        $this->assertStringContainsString('modal', $html);
    }


    public function testCreateHeaderElementsEmptyReturnsString(): void
    {
        $ctx = new PageContext();
        $this->assertIsString($ctx->createHeaderElements());
    }


    // -- empty state ---------------------------------------------------------

    public function testEmptyContextReturnsEmptyCollections(): void
    {
        $ctx = new PageContext();
        $this->assertSame([], $ctx->getHeaderDom());
        $this->assertSame([], $ctx->getBodyDom());
        $this->assertSame('', $ctx->getBodyClasses());
        $this->assertSame('', $ctx->getBodyClassAttr());
    }

}
