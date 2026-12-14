<?php
	use n2n\impl\web\ui\view\html\HtmlView;
	use n2n\web\http\csp\PolicyDirective;
	use n2n\web\http\csp\PolicySource;

	$view = HtmlView::view($this);
	$view->getHtmlProperties()->addContentSecurityPolicyDirective(PolicyDirective::SCRIPT_SRC_ELEM,
			new PolicySource('https://content.example.com'));
	$view->useTemplate('\n2n\impl\web\ui\view\html\mock\template');
?>
<p>content</p>
