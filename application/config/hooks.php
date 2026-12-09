<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/userguide3/general/hooks.html
|
*/

$hook['post_controller_constructor'][] = function () {
    @date_default_timezone_set('Asia/Kolkata');
    $CI =& get_instance();
    if ($CI && isset($CI->db) && is_object($CI->db)) {
        try {
            @$CI->db->query("SET time_zone = '+05:30'");
        } catch (\Throwable $e) {
            // Non-fatal timezone sync
        }
    }
};
