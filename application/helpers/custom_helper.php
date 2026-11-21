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
        [
            'name' => 'appoinments',
            'description' => 'Janji temu',
        ],
        [
            'name' => 'cart',
            'description' => 'Keranjang Belanja',
        ],
        [
            'name' => 'categories',
            'description' => 'Kategori',
        ],
        [
            'name' => 'classes',
            'description' => 'Kelas',
        ],
        [
            'name' => 'cms',
            'description' => 'Content Management System',
        ],
        [
            'name' => 'cms_menu',
            'description' => 'Menu CMS',
        ],
        [
            'name' => 'cms_pages',
            'description' => 'Halaman CMS',
        ],
        [
            'name' => 'detail_transaction',
            'description' => 'Detail Transaksi',
        ],
        [
            'name' => 'discount',
            'description' => 'Diskon',
        ],
        [
            'name' => 'enrollments',
            'description' => 'Pendaftaran kelas',
        ],
        [
            'name' => 'footer',
            'description' => 'Footer',
        ],
        [
            'name' => 'manajemen_role',
            'description' => 'Manajemen Role',
        ],
        [
            'name' => 'mentor_availabilities',
            'description' => 'Ketersediaan Mentor',
        ],
        [
            'name' => 'permissions',
            'description' => 'Izin Akses',
        ],
        [
            'name' => 'profile',
            'description' => 'Profil',
        ],
        [
            'name' => 'progress',
            'description' => 'Progres',
        ],
        [
            'name' => 'question_answer',
            'description' => 'Jawaban pertanyaan',
        ],
        [
            'name' => 'quiz',
            'description' => 'Kuis',
        ],
        [
            'name' => 'quiz_question',
            'description' => 'Pertanyaan Kuis',
        ],
        [
            'name' => 'report',
            'description' => 'Laporan',
        ],
        [
            'name' => 'roles',
            'description' => 'Role',
        ],
        [
            'name' => 'role_permissions',
            'description' => 'Izin Role',
        ],
        [
            'name' => 'sections',
            'description' => 'Bagian CMS',
        ],
        [
            'name' => 'setting',
            'description' => 'Pengaturan',
        ],
        [
            'name' => 'setting_footer',
            'description' => 'Pengaturan Footer',
        ],
        [
            'name' => 'setting_slider',
            'description' => 'Pengaturan Slider',
        ],
        [
            'name' => 'student',
            'description' => 'Siswa',
        ],
        [
            'name' => 'transactions',
            'description' => 'Transaksi',
        ],
        [
            'name' => 'users',
            'description' => 'Pengguna',
        ],
        [
            'name' => 'user_answer',
            'description' => 'Jawaban quis siswa',
        ],
        [
            'name' => 'user_quiz',
            'description' => 'Kuis siswa',
        ],
        [
            'name' => 'user_roles',
            'description' => 'Role Pengguna',
        ],
        [
            'name' => 'videos',
            'description' => 'Video',
        ],
        [
            'name' => 'video_files',
            'description' => 'File Video',
        ],
        [
            'name' => 'log_history',
            'description' => 'Riwayat Tindakan',
        ],
        [
            'name' => 'chatbot_faq',
            'description' => 'Chat Bot',
        ],
        [
            'name' => 'contact',
            'description' => 'Saran & Masukan ',
        ],
        [
            'name' => 'certificates',
            'description' => 'Sertifikat ',
        ],
    ];

    return $module;
}

?>