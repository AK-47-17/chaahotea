<?php

if(function_exists('vc_map')) {
    return;
}

if( function_exists('vc_set_as_theme') ){
	add_action('vc_before_init', 'cstheme_vcSetAsTheme');
	function cstheme_vcSetAsTheme() {
		vc_set_as_theme($disable_updater = true);
	}
}

$cstheme_vc_templates_dir = get_template_directory() . '/inc/vc/shortcodes';
if (function_exists("vc_set_shortcodes_templates_dir")) {
	vc_set_shortcodes_templates_dir($cstheme_vc_templates_dir);
}

require_once get_template_directory() . '/inc/vc/custom_params.php';
require_once get_template_directory() . '/inc/vc/js_composer_bridge.php';