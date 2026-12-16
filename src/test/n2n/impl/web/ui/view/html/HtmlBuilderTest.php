<?php

namespace n2n\impl\web\ui\view\html;

use n2n\core\container\N2nContext;
use n2n\core\module\Module;
use n2n\util\io\ob\OutputBuffer;
use PHPUnit\Framework\TestCase;

class HtmlBuilderTest extends TestCase {

	private function createHtmlBuilder(): HtmlBuilder {
		$view = new class('script.html', 'view', $this->createMock(Module::class),
				$this->createMock(N2nContext::class)) extends HtmlView {
		};
		return new HtmlBuilder($view, new OutputBuffer());
	}

	private function str(mixed $uiComponent): string {
		return preg_replace('/\s+/', ' ', (string) $uiComponent);
	}

	function testGetLink() {
		$html = $this->createHtmlBuilder();
		$this->assertSame('<a href="https://example.com/a">Label</a>',
				$this->str($html->getLink('https://example.com/a', 'Label')));
		$this->assertSame('<a href="/a/b">/a/b</a>', $this->str($html->getLink('/a/b')));
		$this->assertSame('<a href="mailto:a%40b.c">a@b.c</a>', $this->str($html->getLink('mailto:a@b.c')));
		$this->assertSame('<a href="tel:%2B41%2044%20123">+41 44 123</a>', $this->str($html->getLink('tel:+41 44 123')));
		$this->assertSame('<a href="mailto:%3Cb%3E%40b.c">&lt;b&gt;@b.c</a>',
				$this->str($html->getLink('mailto:%3Cb%3E@b.c')));
	}

	function testGetLinkRejectsJavascript() {
		$this->expectException(\InvalidArgumentException::class);
		$this->createHtmlBuilder()->getLink('javascript:alert(1)', 'Label');
	}

	function testGetLinkRejectsJavascriptWithoutLabel() {
		$this->expectException(\InvalidArgumentException::class);
		$this->createHtmlBuilder()->getLink('javascript:alert(1)');
	}

	function testGetLinkCustomSchemes() {
		$html = $this->createHtmlBuilder();
		$this->assertSame('<a href="ftp://example.com/a">Label</a>',
				$this->str($html->getLink('ftp://example.com/a', 'Label', allowedSchemes: ['ftp'])));

		$this->expectException(\InvalidArgumentException::class);
		$html->getLink('https://example.com/a', 'Label', allowedSchemes: ['ftp']);
	}

	function testGetLinkNullDisablesCheck() {
		$this->assertSame('<a href="javascript:alert%281%29">Label</a>',
				$this->str($this->createHtmlBuilder()->getLink('javascript:alert(1)', 'Label', allowedSchemes: null)));
	}

	function testGetLinkStart() {
		$html = $this->createHtmlBuilder();
		$this->assertSame('<a href="https://example.com/a">', $this->str($html->getLinkStart('https://example.com/a')));
		$html->getLinkEnd();

		$this->assertSame('<a href="ftp://example.com/a">',
				$this->str($html->getLinkStart('ftp://example.com/a', allowedSchemes: ['ftp'])));
		$html->getLinkEnd();

		$this->expectException(\InvalidArgumentException::class);
		$html->getLinkStart('javascript:alert(1)');
	}
}
