<?php

namespace Pavex\Utils;


/**
 * Holds all HTML document state for a page response.
 *
 * @author  pavex@ines.cz
 * @package Pavex\Utils
 */
class PageContext
{

    public string $charset = 'utf-8';
    public ?string $lang = null;
    public ?string $title = null;
    public ?string $description = null;
    public ?string $keywords = null;
    public ?string $canonical = null;

    private array $header_dom = [];
    private array $dom = [];
    private array $body_classes = [];


    /** Registers a <script> tag in <head>. */
    public function js(string $src, bool $defer = true): void
    {
        $this->header_dom[] = ['script', ['src' => $src, 'defer' => $defer ?: null], ''];
    }


    /** Registers a <link rel="stylesheet"> tag in <head>. */
    public function css(string $href, string $media = 'all'): void
    {
        $this->header_dom[] = ['link', ['rel' => 'stylesheet', 'href' => $href, 'media' => $media]];
    }


    /** Adds an arbitrary element descriptor to <head>. */
    public function addHeaderElement(array $element): void
    {
        $this->header_dom[] = $element;
    }


    /** Adds an arbitrary element descriptor to <body>. */
    public function addBodyElement(array $element): void
    {
        $this->dom[] = $element;
    }


    /** Adds a CSS class to the <body> tag. */
    public function addBodyClass(string $class): void
    {
        $this->body_classes[] = $class;
    }


    /** Returns raw DOM descriptor array for <head>. */
    public function getHeaderDom(): array
    {
        return $this->header_dom;
    }


    /** Returns raw DOM descriptor array for <body>. */
    public function getBodyDom(): array
    {
        return $this->dom;
    }


    /** Returns body class list as a space-separated string. */
    public function getBodyClasses(): string
    {
        return implode(' ', $this->body_classes);
    }


    /** Returns rendered HTML string of all <head> elements. */
    public function createHeaderElements(): string
    {
        return (string) Html::createDom($this->header_dom);
    }


    /** Returns rendered HTML string of all <body> elements. */
    public function createBodyElements(): string
    {
        return (string) Html::createDom($this->dom);
    }


    /** Returns a ready-to-use HTML class attribute string. */
    public function getBodyClassAttr(): string
    {
        $classes = $this->getBodyClasses();

        return $classes ? ' class="' . $classes . '"' : '';
    }


}
