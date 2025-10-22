<?php

// Modify GF submit button
add_filter('gform_submit_button', function ($button, $form) {
	$dom = new DOMDocument();
	$dom->loadHTML('<?xml encoding="utf-8" ?>' . $button);
	$input = $dom->getElementsByTagName('input')->item(0);
	$new_button = $dom->createElement('button');
	$new_button->appendChild($dom->createTextNode($input->getAttribute('value')));
	$input->removeAttribute('value');
	$classes = $input->getAttribute('class');
	$classes = str_replace(' button', '', $classes);
	$classes .= ' btn';
	$input->setAttribute('class', $classes);
	foreach ($input->attributes as $attribute) {
		$new_button->setAttribute($attribute->name, $attribute->value);
	}
	$input->parentNode->replaceChild($new_button, $input);

	return $dom->saveHtml($new_button);
}, 10, 2);

add_filter('gform_init_scripts_footer', 'init_scripts');
function init_scripts() {
    return true;
}