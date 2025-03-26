<?php
if (!function_exists('add_head_content')) {
    function add_head_content($content) {
        $CI = &get_instance();
        if (!isset($CI->head_content)) {
            $CI->head_content = '';
        }
        $CI->head_content .= $content . "\n";
    }
}

if (!function_exists('get_head_content')) {
    function get_head_content() {
        $CI = &get_instance();
        return isset($CI->head_content) ? $CI->head_content : '';
    }
}

?>