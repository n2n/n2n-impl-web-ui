<?php
	use n2n\impl\web\ui\view\html\HtmlView;
	use n2n\web\http\csp\PolicyDirective;
	use n2n\web\http\csp\PolicySource;

	$view = HtmlView::view($this);
	$view->getHtmlProperties()->addContentSecurityPolicyDirective(PolicyDirective::SCRIPT_SRC_ELEM,
			new PolicySource('https://template.example.com'));
?>
<div>template</div>
