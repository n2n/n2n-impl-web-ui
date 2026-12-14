<?php

namespace n2n\impl\web\ui\view\html;

use n2n\core\container\N2nContext;
use n2n\core\module\Module;
use n2n\web\http\csp\ContentSecurityPolicy;
use n2n\web\http\csp\PolicyDirective;
use n2n\web\http\csp\PolicySource;
use n2n\web\http\Response;
use n2n\web\ui\ViewFactory;
use PHPUnit\Framework\TestCase;

class HtmlViewTest extends TestCase {

	/**
	 * @return ContentSecurityPolicy[]|null[] all policies set on the response, in order
	 */
	private function prepareForResponse(bool $contentSecurityPolicyEnabled, HtmlProperties $htmlProperties): array {
		$view = new class('script.html', 'view', $this->createMock(Module::class),
				$this->createMock(N2nContext::class)) extends HtmlView {
			public function isInitialized() {
				return true;
			}
		};
		(new \ReflectionProperty(HtmlView::class, 'htmlProperties'))->setValue($view, $htmlProperties);
		$view->setContentSecurityPolicyDisabled(!$contentSecurityPolicyEnabled);

		$csps = [];
		$response = $this->createMock(Response::class);
		$response->method('setContentSecurityPolicy')
				->willReturnCallback(function (?ContentSecurityPolicy $c) use (&$csps) {
					$csps[] = $c;
				});

		$view->prepareForResponse($response);
		return $csps;
	}

	private function createView(string $scriptName, N2nContext $n2nContext): HtmlView {
		return new class(__DIR__ . '/mock/' . $scriptName . '.html.php', 'n2n\\impl\\web\\ui\\view\\html\\mock\\' . $scriptName,
				$this->createMock(Module::class), $n2nContext) extends HtmlView {
		};
	}

	function testDefaultPolicy() {
		$view = $this->createView('content', $this->createMock(N2nContext::class));

		$this->assertEquals(HtmlProperties::createDefaultContentSecurityPolicy()->toHeaderStr(),
				$view->getContentSecurityPolicy()->toHeaderStr());
		$this->assertTrue($view->getHtmlProperties()->getContentSecurityPolicy()->isEmpty());
	}

	function testCompileAppendsHtmlPropertiesAndTemplatePolicies() {
		$n2nContext = $this->createMock(N2nContext::class);
		$templateView = $this->createView('template', $n2nContext);
		$viewFactory = $this->createMock(ViewFactory::class);
		$viewFactory->method('create')->willReturn($templateView);
		$n2nContext->method('lookup')->with(ViewFactory::class)->willReturn($viewFactory);

		$view = $this->createView('content', $n2nContext);
		$view->initialize();

		$header = $view->getContentSecurityPolicy()->toHeaderStr();
		$this->assertStringContainsString(
				'script-src-elem \'self\' https://content.example.com https://template.example.com', $header);
		$this->assertStringContainsString('default-src \'self\'', $header);

		$csps = [];
		$response = $this->createMock(Response::class);
		$response->method('setContentSecurityPolicy')
				->willReturnCallback(function (?ContentSecurityPolicy $c) use (&$csps) {
					$csps[] = $c;
				});
		$view->prepareForResponse($response);
		$this->assertSame([$view->getContentSecurityPolicy()], $csps);
	}

	function testNoPolicyIfDisabled() {
		$this->assertEmpty($this->prepareForResponse(false, new HtmlProperties()));
	}
}
