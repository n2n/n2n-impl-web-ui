<?php

namespace n2n\impl\web\ui\view\html;

use n2n\web\http\csp\ContentSecurityPolicy;
use n2n\web\http\csp\PolicyDirective;
use n2n\web\http\csp\PolicySource;
use PHPUnit\Framework\TestCase;

class HtmlPropertiesTest extends TestCase {

	private const DEFAULT_CSP = 'default-src \'self\'; object-src \'none\'; base-uri \'self\'; '
			. 'form-action \'self\'; frame-ancestors \'self\'; upgrade-insecure-requests; '
			. 'script-src-elem \'self\'; style-src-elem \'self\'; img-src \'self\'';

	function testDefaultContentSecurityPolicy() {
		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME . ': ' . self::DEFAULT_CSP,
				HtmlProperties::createDefaultContentSecurityPolicy()->toHeaderStr());
	}

	function testDefaultContentSecurityPolicyCanBeParsed() {
		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME . ': ' . self::DEFAULT_CSP,
				ContentSecurityPolicy::parse(self::DEFAULT_CSP)->toHeaderStr());
	}

	function testContentSecurityPolicyInitiallyEmpty() {
		$this->assertTrue((new HtmlProperties())->getContentSecurityPolicy()->isEmpty());
	}

	function testSourcesAdded() {
		$htmlProperties = new HtmlProperties();
		$htmlProperties->addContentSecurityPolicyDirective(PolicyDirective::SCRIPT_SRC_ELEM,
				new PolicySource('https://cdn.example.com'));

		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME . ': script-src-elem https://cdn.example.com',
				$htmlProperties->getContentSecurityPolicy()->toHeaderStr());
	}

	function testMerge() {
		$htmlProperties = new HtmlProperties();
		$htmlProperties->addContentSecurityPolicyDirective(PolicyDirective::SCRIPT_SRC_ELEM,
				new PolicySource('https://a.example.com'));
		$other = new HtmlProperties();
		$other->addContentSecurityPolicyDirective(PolicyDirective::SCRIPT_SRC_ELEM,
				new PolicySource('https://a.example.com'));
		$other->addContentSecurityPolicyDirective(PolicyDirective::SCRIPT_SRC_ELEM,
				new PolicySource('https://b.example.com'));

		$htmlProperties->merge($other);

		$this->assertEquals(ContentSecurityPolicy::HEADER_NAME
						. ': script-src-elem https://a.example.com https://b.example.com',
				$htmlProperties->getContentSecurityPolicy()->toHeaderStr());
	}
}
