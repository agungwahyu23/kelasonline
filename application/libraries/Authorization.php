<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Authorization Library
 *
 * Bertanggung jawab untuk:
 * - Mengambil daftar permission user dari database (via user_roles → role_permissions → permissions)
 * - Cache permission ke session agar tidak query DB setiap request (lazy load)
 * - Menyediakan method pengecekan permission: hasPermission(), can()
 * - Super admin bypass: role MASTER selalu return true pada semua pengecekan
 *
 * Permission format: action.module (contoh: create.users, read.dashboard)
 */
class Authorization
{
    /** @var CI_Controller */
    protected $CI;

    /** @var string Kunci session untuk menyimpan cache permission */
    const SESSION_KEY = 'user_permissions';

    /** @var string Kunci session untuk menandai user adalah super admin */
    const SESSION_SUPERADMIN_KEY = 'is_super_admin';

    /** @var string Nama role super admin (case-insensitive) */
    const SUPERADMIN_ROLE = 'MASTER';

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    /**
     * Cek apakah user saat ini memiliki permission tertentu.
     *
     * @param  string $permission_key Format: action.module (contoh: 'read.users')
     * @return bool
     */
    public function hasPermission($permission_key)
    {
        // Jika belum login, langsung return false
        if (!$this->CI->session->userdata('status')) {
            return false;
        }

        // Super admin bypass — langsung return true
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Load permission (lazy: dari session kalau ada, dari DB kalau belum)
        $permissions = $this->getPermissions();

        return in_array($permission_key, $permissions);
    }

    /**
     * Alias dari hasPermission() — untuk kenyamanan penggunaan di view.
     *
     * Contoh di view: <?php if (can('read.users')): ?>
     *
     * @param  string $permission_key
     * @return bool
     */
    public function can($permission_key)
    {
        return $this->hasPermission($permission_key);
    }

    /**
     * Cek apakah user memiliki SEMUA permission dalam array.
     *
     * @param  array $permission_keys
     * @return bool
     */
    public function hasAllPermissions(array $permission_keys)
    {
        foreach ($permission_keys as $key) {
            if (!$this->hasPermission($key)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Cek apakah user memiliki SALAH SATU permission dalam array.
     *
     * @param  array $permission_keys
     * @return bool
     */
    public function hasAnyPermission(array $permission_keys)
    {
        foreach ($permission_keys as $key) {
            if ($this->hasPermission($key)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Apakah user saat ini adalah super admin (role MASTER)?
     *
     * @return bool
     */
    public function isSuperAdmin()
    {
        // Cek cache session terlebih dahulu
        $cached = $this->CI->session->userdata(self::SESSION_SUPERADMIN_KEY);
        if ($cached !== null && $cached !== '') {
            return (bool) $cached;
        }

        // Belum di-cache, query DB
        $is_super = $this->_checkSuperAdmin();

        // Simpan ke session
        $this->CI->session->set_userdata(self::SESSION_SUPERADMIN_KEY, $is_super ? 1 : 0);

        return $is_super;
    }

    /**
     * Ambil daftar permission user saat ini.
     * Lazy load: ambil dari session kalau sudah ada, query DB kalau belum.
     *
     * @return array Array of permission keys (string), contoh: ['read.users', 'create.users']
     */
    public function getPermissions()
    {
        // Coba ambil dari session cache
        $cached = $this->CI->session->userdata(self::SESSION_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        // Belum ada di session, query dari DB
        $permissions = $this->_loadPermissionsFromDB();

        // Simpan ke session
        $this->CI->session->set_userdata(self::SESSION_KEY, $permissions);

        return $permissions;
    }

    /**
     * Hapus cache permission dari session.
     * Dipanggil saat role user berubah agar permission di-reload.
     *
     * @return void
     */
    public function clearCache()
    {
        $this->CI->session->unset_userdata(self::SESSION_KEY);
        $this->CI->session->unset_userdata(self::SESSION_SUPERADMIN_KEY);
    }

    /**
     * Ambil data user saat ini dari session.
     *
     * @return array|null
     */
    public function currentUser()
    {
        if (!$this->CI->session->userdata('status')) {
            return null;
        }

        return [
            'username' => $this->CI->session->userdata('username'),
            'name'     => $this->CI->session->userdata('name'),
            'email'    => $this->CI->session->userdata('email'),
            'role'     => $this->CI->session->userdata('role'),
            'roles'    => $this->CI->session->userdata('roles'),
            'user_id'  => $this->CI->session->userdata('user_id'),
        ];
    }

    // =========================================================================
    // Private Methods
    // =========================================================================

    /**
     * Query permission user dari database.
     * Flow: username → users.id → user_roles → role_permissions → permissions.key
     *
     * @return array Array of permission keys
     */
    private function _loadPermissionsFromDB()
    {
        $username = $this->CI->session->userdata('username');
        if (empty($username)) {
            return [];
        }

        // Ambil user_id dari username
        $user = $this->CI->db
            ->select('id')
            ->get_where('users', ['username' => $username])
            ->row();

        if (!$user) {
            return [];
        }

        $user_id = $user->id;

        // Query: user_roles → role_permissions → permissions
        $this->CI->db->select('permissions.key');
        $this->CI->db->from('user_roles');
        $this->CI->db->join('role_permissions', 'role_permissions.role_id = user_roles.role_id', 'inner');
        $this->CI->db->join('permissions', 'permissions.id = role_permissions.permission_id', 'inner');
        $this->CI->db->where('user_roles.user_id', $user_id);

        $result = $this->CI->db->get()->result();

        if (empty($result)) {
            return [];
        }

        // Buat flat array dari permission keys
        return array_column((array) $result, 'key');
    }

    /**
     * Cek apakah user saat ini memiliki role MASTER (super admin).
     * Query: username → users.id → user_roles → roles.name = 'MASTER'
     *
     * @return bool
     */
    private function _checkSuperAdmin()
    {
        $username = $this->CI->session->userdata('username');
        if (empty($username)) {
            return false;
        }

        // Ambil user_id
        $user = $this->CI->db
            ->select('id')
            ->get_where('users', ['username' => $username])
            ->row();

        if (!$user) {
            return false;
        }

        // Cek apakah user punya role MASTER
        $this->CI->db->select('roles.id');
        $this->CI->db->from('user_roles');
        $this->CI->db->join('roles', 'roles.id = user_roles.role_id', 'inner');
        $this->CI->db->where('user_roles.user_id', $user->id);
        $this->CI->db->where('UPPER(roles.name)', strtoupper(self::SUPERADMIN_ROLE));
        $row = $this->CI->db->get()->row();

        return ($row !== null);
    }
}
