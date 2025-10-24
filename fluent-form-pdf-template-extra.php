<?php

/*
Plugin Name: Fluent Form PDF Template Extra
Description: This plugin adds extra PDF templates to Fluent Forms PDF add-on.
Version: 1.0.0
Author: Your Name
License: GPL2
Text Domain: fluentform-pdf-template-extra
*/

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

require_once ABSPATH . 'wp-content/plugins/fluentforms-pdf/Classes/Templates/TemplateManager.php';

add_action('fluentform/loaded', function () {
    if (!defined('FLUENTFORM_PDF_VERSION')) {
        return;                                 //checking if fluent form is activated otherwise do nothing
    }
    include 'FluentExtraTemplateDemo.php';      // including the template class you just created
    add_filter('fluentform/pdf_templates', function ($templates, $form) {
        $templates['demo_template'] = [
            'name' => 'My Custom Invoice',
            'class' => '\FluentExtraTemplateDemo',
            'key' => 'demo_template',
            'preview' => plugin_dir_url(__FILE__) . 'assets/images/tabular.png'
        ];
        return $templates;
    }, 10, 2);
});
