<?php

namespace n2n\impl\web\ui\view\html;

use n2n\web\http\csp\ContentSecurityPolicy;
use n2n\web\http\csp\PolicyDirective;
use n2n\web\http\csp\PolicySource;
use PHPUnit\Framework\TestCase;

class HtmlPropertiesTest extends TestCase {

	private const DEFAULT_CSP = 'default-src \'self\'; object-src \'none\'; base-uri \'self\'; '
			. 'form-action \'self\'; frame-ancestors \'self\'; upgrade-insecure-requests; '
			. 'script-src-elem \'self\'; style-src-elem \'self\'';

	function testDefaultContentSecurityPolicy() {
		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME . ': ' . self::DEFAULT_CSP,
				(new HtmlProperties())->getContentSecurityPolicy()->toHeaderStr());
	}

	function testDefaultContentSecurityPolicyCanBeParsed() {
		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME . ': ' . self::DEFAULT_CSP,
				ContentSecurityPolicy::parse(self::DEFAULT_CSP)->toHeaderStr());
	}

	function testSourcesAddedToDefault() {
		$htmlProperties = new HtmlProperties();
		$htmlProperties->addContentSecurityPolicyDirective(PolicyDirective::SCRIPT_SRC_ELEM,
				new PolicySource('https://cdn.example.com'));

		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME . ': ' . str_replace('script-src-elem \'self\'',
						'script-src-elem \'self\' https://cdn.example.com', self::DEFAULT_CSP),
				$htmlProperties->getContentSecurityPolicy()->toHeaderStr());
	}

	function testMergeKeepsDefaultOnce() {
		$htmlProperties = new HtmlProperties();
		$htmlProperties->merge(new HtmlProperties());

		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME . ': ' . self::DEFAULT_CSP,
				$htmlProperties->getContentSecurityPolicy()->toHeaderStr());
	}
}
