<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller — Base Controller untuk semua controller backend
 *
 * Cara penggunaan (backward compatible):
 * Controller yang sudah ada tetap extends CI_Controller dan tidak perlu diubah.
 * Controller baru atau yang dimigrasikan bisa extends MY_Controller untuk
 * mendapat fitur authorization otomatis.
 *
 * Keuntungan extends MY_Controller:
 * - Authorization library sudah di-load otomatis
 * - Helper custom sudah di-load otomatis
 * - Method check_permission() tersedia
 * - Method loadBackendView() tersedia (menggantikan loadContent() yang duplikat)
 */
class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load Authorization library — tersedia sebagai $this->authorization
        $this->load->library('authorization');

        // Load helper yang sering digunakan di backend
        $this->load->helper(['custom', 'form', 'url']);
    }

    // =========================================================================
    // Authorization Methods
    // =========================================================================

    /**
     * Enforce permission — jika tidak punya akses, tampilkan 403.
     * Jika belum login, redirect ke halaman login.
     *
     * Contoh penggunaan di controller:
     *   $this->check_permission('create.users');
     *
     * @param  string $permission_key Format: action.module
     * @return void
     */
    protected function check_permission($permission_key)
    {
        // Belum login → redirect ke login
        if (!$this->session->userdata('status')) {
            redirect('login');
            return;
        }

        // Sudah login tapi tidak punya permission → 403
        if (!$this->authorization->hasPermission($permission_key)) {
            show_error(
                'Anda tidak memiliki akses ke halaman ini. Permission yang dibutuhkan: <strong>' . htmlspecialchars($permission_key) . '</strong>',
                403,
                'Akses Ditolak (403 Forbidden)'
            );
        }
    }

    /**
     * Require user sudah login. Jika belum login, redirect ke login.
     * Setara dengan check_not_login() di custom_helper.php.
     *
     * @return void
     */
    protected function require_login()
    {
        if (!$this->session->userdata('status')) {
            redirect('login');
        }
    }

    /**
     * Shortcut: cek permission tanpa terminate (return bool).
     *
     * @param  string $permission_key
     * @return bool
     */
    protected function can($permission_key)
    {
        return $this->authorization->hasPermission($permission_key);
    }

    // =========================================================================
    // View Loader — menggantikan loadContent() yang duplikat di tiap controller
    // =========================================================================

    /**
     * Load halaman backend (admin panel).
     * Wrapper untuk loadContent() agar tidak duplikat di setiap controller.
     *
     * @param  string $page  Path ke view file (relatif dari application/views/)
     * @param  array  $data  Data yang dikirim ke view
     * @return void
     */
    public function loadBackendView($page, $data = [])
    {
        $this->load->view('backend/partials/head', $data);
        $this->load->view('backend/partials/navbar', $data);
        $this->load->view('backend/partials/sidebar', $data);
        $this->load->view($page, $data);
        $this->load->view('backend/partials/footer', $data);
        $this->load->view('backend/partials/js', $data);
    }
}
