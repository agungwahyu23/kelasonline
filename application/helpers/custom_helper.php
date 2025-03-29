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

function check_already_login()
{ 
    $CI =& get_instance();
    $user_session = $CI->session->userdata('userid');
    if($user_session){
        redirect('dashboard');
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

function check_admin(){
    $CI =& get_instance();
    $CI->load->library('fungsi');
    if ($CI->fungsi->user_login()->level != 1) {
        redirect('dashboard');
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

?>