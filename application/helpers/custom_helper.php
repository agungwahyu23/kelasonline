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


function check_not_login()
{ 
    $CI =& get_instance();
    $user_session = $CI->session->userdata('status');
    if(!$user_session){
        redirect('login');
    }   
}

function indo_currency($nominal){
    $result = "Rp" . number_format($nominal, 2, ',', '.');
    return $result;
}

function indo_date($date){
    $d = substr($date,8,2);
    $m = substr($date,5,2);
    $y = substr($date,0,4);
    return $d.'/'.$m.'/'.$y;
}

function config_ipaymu() 
{
    $ipaymu = [
        'va' => '0000005816908859',
        'api_key' => 'SANDBOX0ECC9206-B2D3-4861-AEE8-744257728779',
        'sandbox' => true,
        'callback_url' => base_url('transaction/callback'),
        'return_url' => base_url('transaction/return'),
        'cancel_url' => base_url('transaction/cancel'),
    ];

    return $ipaymu;
}

function module_list()
{
    $module = [
        'appoinments',
        'cart',
        'categories',
        'classes',
        'detail_transaction',
        'discount',
        'enrollments',
        'footer',
        'mentor_availabilities',
        'permissions',
        'progress',
        'question_answer',
        'quiz',
        'quiz_question',
        'roles',
        'role_permissions',
        'sections',
        'setting',
        'setting_footer',
        'setting_slider',
        'transactions',
        'users',
        'user_answer',
        'user_quiz',
        'user_roles',
        'videos',
        'video_files',
    ];

    return $module;
}

?>