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
        'cms',
        'cms_menu',
        'cms_pages',
        'detail_transaction',
        'discount',
        'enrollments',
        'footer',
        'manajemen_role',
        'mentor_availabilities',
        'permissions',
        'profile',
        'progress',
        'question_answer',
        'quiz',
        'quiz_question',
        'report',
        'roles',
        'role_permissions',
        'sections',
        'setting',
        'setting_footer',
        'setting_slider',
        'student',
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

// =============================================================================
// RBAC Authorization Helpers
// Membutuhkan Authorization library yang sudah di-load.
// =============================================================================

/**
 * Cek apakah user saat ini memiliki permission tertentu.
 * Shortcut untuk $CI->authorization->hasPermission($key).
 *
 * Contoh di view:
 *   <?php if (can('create.users')): ?>
 *     <button>Tambah User</button>
 *   <?php endif; ?>
 *
 * @param  string $permission_key Format: action.module (contoh: 'read.users')
 * @return bool
 */
// if (!function_exists('can')) {
//     function can($permission_key)
//     {
//         $CI =& get_instance();
//         if (!isset($CI->authorization)) {
//             $CI->load->library('authorization');
//         }
//         return $CI->authorization->hasPermission($permission_key);
//     }
// }

/**
 * Alias dari can() — nama yang lebih eksplisit.
 *
 * @param  string $permission_key
 * @return bool
 */
// if (!function_exists('hasPermission')) {
//     function hasPermission($permission_key)
//     {
//         return can($permission_key);
//     }
// }

/**
 * Ambil data user yang sedang login dari session.
 *
 * @return array|null  Array dengan key: username, name, email, role, roles, user_id
 */
// if (!function_exists('currentUser')) {
//     function currentUser()
//     {
//         $CI =& get_instance();
//         if (!isset($CI->authorization)) {
//             $CI->load->library('authorization');
//         }
//         return $CI->authorization->currentUser();
//     }
// }

/**
 * Ambil daftar semua permission key milik user saat ini.
 *
 * @return array  Contoh: ['read.users', 'create.users', 'read.dashboard']
 */
// if (!function_exists('permissionList')) {
//     function permissionList()
//     {
//         $CI =& get_instance();
//         if (!isset($CI->authorization)) {
//             $CI->load->library('authorization');
//         }
//         return $CI->authorization->getPermissions();
//     }
// }

/**
 * Cek apakah user adalah super admin (role MASTER).
 *
 * @return bool
 */
// if (!function_exists('isMaster')) {
//     function isMaster()
//     {
//         $CI =& get_instance();
//         if (!isset($CI->authorization)) {
//             $CI->load->library('authorization');
//         }
//         return $CI->authorization->isSuperAdmin();
//     }
// }

/**
 * Enforce permission di controller — return HTTP 403 jika tidak punya akses.
 * Jika sudah login tapi tidak punya permission, tampilkan halaman forbidden.
 * Jika belum login, redirect ke login.
 *
 * Contoh di controller:
 *   check_permission_or_403('create.users');
 *
 * @param  string $permission_key
 * @return void
 */
// if (!function_exists('check_permission_or_403')) {
//     function check_permission_or_403($permission_key)
//     {
//         $CI =& get_instance();

//         // Belum login → redirect ke login
//         if (!$CI->session->userdata('status')) {
//             redirect('login');
//             return;
//         }

//         // Sudah login tapi tidak punya permission → 403
//         if (!can($permission_key)) {
//             show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak (403 Forbidden)');
//         }
//     }
// }

?>