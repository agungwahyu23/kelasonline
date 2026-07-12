<?php

function can($permission)
{
    $CI =& get_instance();

    return $CI->permission->can($permission);
}

function cannot($permission)
{
    return !can($permission);
}

function hasRole($role)
{
    $CI =& get_instance();

    return $CI->permission->hasRole($role);
}

/**
 * Menampilkan seluruh isi session (untuk debugging)
 */
if (!function_exists('dumpSession')) {
    function dumpSession()
    {
        $CI =& get_instance();

        echo '<pre>';
        print_r($CI->session->userdata());
        echo '</pre>';
    }
}