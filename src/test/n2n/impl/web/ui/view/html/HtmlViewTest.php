<?php

namespace n2n\impl\web\ui\view\html;

use n2n\core\config\WebConfig;
use n2n\core\container\N2nContext;
use n2n\core\module\Module;
use n2n\web\http\csp\ContentSecurityPolicy;
use n2n\web\http\csp\PolicyDirective;
use n2n\web\http\csp\PolicySource;
use n2n\web\http\Response;
use PHPUnit\Framework\TestCase;

class HtmlViewTest extends TestCase {

	/**
	 * @return ContentSecurityPolicy[]|null[] all policies set on the response, in order
	 */
	private function prepareForResponse(bool $viewContentSecurityPolicyEnabled, HtmlProperties $htmlProperties): array {
		$n2nContext = $this->createMock(N2nContext::class);
		$n2nContext->method('lookup')->with(WebConfig::class)
				->willReturn(new WebConfig(viewContentSecurityPolicyEnabled: $viewContentSecurityPolicyEnabled));

		$view = new class('script.html', 'view', $this->createMock(Module::class), $n2nContext) extends HtmlView {
			public function isInitialized() {
				return true;
			}
		};
		(new \ReflectionProperty(HtmlView::class, 'htmlProperties'))->setValue($view, $htmlProperties);

		$csps = [];
		$response = $this->createMock(Response::class);
		$response->method('setContentSecurityPolicy')
				->willReturnCallback(function (?ContentSecurityPolicy $c) use (&$csps) {
					$csps[] = $c;
				});

		$view->prepareForResponse($response);
		return $csps;
	}

	function testHtmlPropertiesPolicyIfEnabled() {
		$htmlProperties = new HtmlProperties();
		$htmlProperties->getContentSecurityPolicy()
				->addSource(PolicyDirective::SCRIPT_SRC, new PolicySource('\'self\''));

		$csps = $this->prepareForResponse(true, $htmlProperties);

		// strict policy of View replaced
		$this->assertCount(2, $csps);
		$this->assertSame($htmlProperties->getContentSecurityPolicy(), $csps[1]);
	}

	function testNoPolicyIfDisabled() {
		$this->assertEmpty($this->prepareForResponse(false, new HtmlProperties()));
	}
}
