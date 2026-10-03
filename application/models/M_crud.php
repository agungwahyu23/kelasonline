<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_crud extends CI_Model {

    // fungsi mengambil data dengan berbagai parameter
    public function getData($table, $param = []) //berikan nilai parameter [] sbg default
    {
        // ambil data dengan join tabel
        $this->db->select('*');
        $this->db->from($table);

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $this->db->where('id', $param['get_by_id']); //jika ya maka tambahkan klausa where berdasarkan id
        }

         // cek apakah terdapat parameter get_by_custom
        if (isset($param['get_by_custom']) && !is_null($param['get_by_custom'])) {
            $this->db->where($param['custom_param'], $param['get_by_custom']); //jika ya maka tambahkan klausa where berdasarkan id
        }

        if (isset($param['get_by_custom2']) && isset($param['custom_param2'])) {
            $this->db->where($param['custom_param2'], $param['get_by_custom2']);
        }

        // cek parameter limit
        if (isset($param['limit'])) {
            if (isset($param['offset'])) {
                $this->db->limit($param['limit'], $param['offset']);
            } else {
                $this->db->limit($param['limit']);
            }
        }

        // lakukan get data pada query dan masukkan dalam variable query
        $query = $this->db->get(); 

        // kembalikan hasil query yang ada pada variabel $query
        return $query;
    }

    public function register($username, $password) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $data = [
            'username' => $username,
            'password' => $hashed_password
        ];
        return $this->db->insert('users', $data);
    }

    public function get_user($username) {
        $this->db->select('
                        users.*,
                        users.role_id as u_role_id,
                        user_roles.role_id,
                        roles.name as role_name
                        ');
        $this->db->from('users');
        $this->db->join('user_roles', 'user_roles.user_id = users.id', 'left');
        $this->db->join('roles', 'user_roles.role_id = roles.id', 'left');
        $this->db->where('users.username', $username);
        return $this->db->get()->row_array();
        // return $this->db->get_where('users', ['username' => $username])->row_array();
    }

    public function input($table, $data) 
    {
        $this->db->insert($table,$data);
        
        $id = $this->db->insert_id(); 

        // param = action, module, description, reference_id, old_data, new_data
		$this->auditlog->save('create', $table, null, $id, null, $data);
    }

    // upsert: insert jika belum ada, update jika sudah ada (berdasarkan unique key)
    public function upsert($table, $data) {
        // Ambil 'key' sebagai acuan utama upsert
        $key = $data['key'];
        
        // Jika ada 'id' yang dikirim (untuk edit manual), gunakan id sebagai prioritas
        $id = isset($data['id']) && !empty($data['id']) ? $data['id'] : null;

        // Cek apakah data sudah ada di database
        $existing = null;
        if ($id) {
            $existing = $this->db->get_where($table, ['id' => $id])->row();
        } else {
            $existing = $this->db->get_where($table, ['key' => $key])->row();
        }

        // Hapus 'id' dari array data agar tidak ikut di-insert/update jika tidak perlu
        $clean_data = $data;
        unset($clean_data['id']);

        if ($existing) {
            // --- UPDATE ---
            $this->db->where('id', $existing->id);
            return $this->db->update($table, $clean_data);
        } else {
            // --- INSERT ---
            return $this->db->insert($table, $clean_data);
        }
    }

    // fungsi untuk update data pada database
    public function update($table, $data, $where) 
    {
        $old_data = $this->db->get_where($table, $where)->row();
        // param = action, module, description, reference_id, old_data, new_data
		$this->auditlog->save('update', $table, null, $old_data->id, $old_data, $data);

        $this->db->where($where);
		$this->db->update($table,$data);
    }
    
    // fungsi untuk hapus data pada database
    public function delete($table, $where) 
    {
        $old_data = $this->db->get_where($table, $where)->row();
        // param = action, module, description, reference_id, old_data, new_data
		$this->auditlog->save('delete', $table, null, $old_data->id, $old_data, null);

        $this->db->where($where);
		$this->db->delete($table);
    }

    public function add_batch($table, $data) {
		return $this->db->insert_batch($table, $data);
	}

    // fungsi mengambil data kelas dengan berbagai parameter
    public function getDataClasses($table, $param = []) //berikan nilai parameter [] sbg default
    {
        // ambil data dengan join tabel
        $this->db->select(
            'classes.*,
            categories.name as category_name'
        );
        $this->db->from($table);
        $this->db->join('categories', 'categories.id = classes.category_id', 'left');

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $this->db->where('id', $param['get_by_id']); //jika ya maka tambahkan klausa where berdasarkan id
        }

         // cek apakah terdapat parameter get_by_custom
        if (isset($param['get_by_custom']) && !is_null($param['get_by_custom'])) {
            $this->db->where($param['custom_param'], $param['get_by_custom']); //jika ya maka tambahkan klausa where berdasarkan id
        }

        // cek apakah terdapat parameter limit
        if (isset($param['limit']) && !is_null($param['limit'])) {
            $this->db->limit($param['limit']); //jika ya maka tambahkan klausa
        }

        // lakukan get data pada query dan masukkan dalam variable query
        $query = $this->db->get(); 

        // kembalikan hasil query yang ada pada variabel $query
        return $query;
    }

    // fungsi untuk mengambil data cart
    public function getDataCart($table, $param = [])
    {
        $auth = $this->session->userdata('username');
        $user = $this->get_user($auth);

        $this->db->select(
            'cart.class_id,
            cart.id,
            classes.title as class_title,
            classes.price,
            classes.thumbnail,
            COUNT(cart.class_id) as qty,
            (COUNT(cart.class_id) * classes.price) AS total'
        );
        $this->db->from($table);
        $this->db->join('classes', 'classes.id = cart.class_id', 'left');
        $this->db->where('cart.user_id', $user['id']);

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_ids']) && !is_null($param['get_by_ids'])) {
            $this->db->where_in('cart.id', $param['get_by_ids']); //jika ya maka tambahkan klausa where berdasarkan id
        }

        $this->db->group_by(['cart.class_id', 'cart.id', 'classes.title', 'classes.price']);
        $query = $this->db->get();

        return $query;
    }

    // fungsi untuk mengambil data siswa
    public function getStudent()
    {

        $this->db->select(
            'users.*,
            role.name as role_name'
        );
        $this->db->from('users');
        $this->db->join('role', 'role.id = users.role_id', 'left');
        $this->db->where('role.name', 'student');
        $query = $this->db->get();

        return $query;
    }

    // fungsi untuk mengambil data transaksi
    public function getDataTransaction($param = []) 
    {
        $this->db->select(
            'transactions.*,
            users.name'
        );    
        $this->db->from('transactions');
        $this->db->join('users', 'users.id = transactions.user_id', 'left');

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $this->db->where('transactions.id', $param['get_by_id']);
        }

        $query = $this->db->get();

        return $query;
    }

    // fungsi untuk mengambil data transaksi
    public function getDetailTransaction($id) 
    {
        $this->db->select(
            'detail_transaction.*,
            classes.title'
        );    
        $this->db->from('detail_transaction');
        $this->db->join('classes', 'classes.id = detail_transaction.class_id', 'left');
        $this->db->where('detail_transaction.transaction_id', $id);

        $query = $this->db->get();

        return $query;
    }

    // fungsi mengambil data kelas dengan berbagai parameter
    public function getDataSection($table, $param = []) //berikan nilai parameter [] sbg default
    {
        // ambil data dengan join tabel
        $this->db->select(
            'sections.id,
            sections.no,
            sections.title,
            classes.title as class_name,
            classes.id as class_id,
            videos.id as video_id,
            videos.title as video_title,
            videos.video_url as video_url,
            videos.duration,
            videos.parent_id'
        );
        $this->db->from($table);
        $this->db->join('classes', 'classes.id = sections.class_id', 'left');
        $this->db->join('videos', 'videos.section_id = sections.id', 'left');
        $this->db->order_by('sections.id', 'ASC');
        $this->db->order_by('videos.id', 'ASC');

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $this->db->where('id', $param['get_by_id']); //jika ya maka tambahkan klausa where berdasarkan id
        }
       
        if (isset($param['get_by_class_id']) && !is_null($param['get_by_class_id'])) {
            $this->db->where('sections.class_id', $param['get_by_class_id']); //jika ya maka tambahkan klausa where berdasarkan id
        }

        // lakukan get data pada query dan masukkan dalam variable query
        $query = $this->db->get(); 

        // kembalikan hasil query yang ada pada variabel $query
        return $query;
    }

    public function save_return($table, $data) 
    {
        return $this->db->insert($table,$data);    
    }

    public function update_return($table, $id, $data) 
    {
        $this->db->where('id', $id);
        return $this->db->update($table, $data);
    }

    public function delete_return($table, $id) 
    {
        $this->db->where('id', $id);
        return $this->db->delete($table);
    }

    public function getUserClasses($table, $param = []) //berikan nilai parameter [] sbg default 
    { 
        // ambil data dengan join tabel 
        $this->db->select( 
            'enrollments.*, 
            classes.title as title, 
            classes.description, 
            classes.price, 
            classes.thumbnail, 
            ' 
        ); 
        $this->db->where('enrollments.status', 'active'); 
        $this->db->from($table); 
        $this->db->join('classes', 'classes.id = enrollments.class_id', 'left'); 
     
        // cek apakah terdapat parameter get_by_id 
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) { 
            $this->db->where('id', $param['get_by_id']); //jika ya maka tambahkan klausa where berdasarkan id 
        } 
 
         // cek apakah terdapat parameter get_by_custom 
        if (isset($param['get_by_custom']) && !is_null($param['get_by_custom'])) { 
            $this->db->where($param['custom_param'], $param['get_by_custom']); //jika ya maka tambahkan klausa where berdasarkan id 
        } 
 
        // lakukan get data pada query dan masukkan dalam variable query 
        $query = $this->db->get();  
 
 
 
 
 
        // kembalikan hasil query yang ada pada variabel $query 
        return $query; 
    }

    public function countData($table, $param = [])
    {
        $this->db->from($table);

        if (isset($param['where']) && is_array($param['where'])) {
            $this->db->where($param['where']);
        }

        if (isset($param['like']) && is_array($param['like'])) {
            $this->db->like($param['like']);
        }

        return $this->db->count_all_results();
    }

    public function getAppointmentStudent($id = null, $role = null) 
    {
        // 1. Tulis query raw Anda
        $sql = "SELECT
                    a.*,
                    av.class_id,
                    av.date,
                    av.start_time,
                    av.end_time,
                    c.title as class_name,
                    student.id AS student_id,
                    student.name AS student_name,
                    student.email AS student_email,
                    student.phone AS student_phone,
                    student.gender AS student_gender,
                    mentor.name AS mentor_name,
                    mentor.phone AS mentor_phone
                FROM
                    appointments AS a
                JOIN mentor_availabilities as av ON av.id = a.availability_id
                JOIN users AS student ON student.id = a.student_id
                JOIN users AS mentor ON mentor.id = a.mentor_id
                JOIN classes as c ON c.id = a.class_id";
        
        $params = array();

        // 2. Logika Dinamis untuk WHERE clause
        if ($id !== null && $role !== null) {
            if ($role === 'student') {
                $sql .= " WHERE a.student_id = ?";
                $params[] = $id;
            } elseif ($role === 'mentor') {
                $sql .= " WHERE a.mentor_id = ?";
                $params[] = $id;
            }elseif ($role === 'appointment') {
            // Khusus ambil 1 row berdasarkan ID appointment itu sendiri
                $sql .= " WHERE a.id = ?";
                $params[] = $id;
            }
        }

        // Tambahkan pengurutan agar data terbaru muncul di atas
        $sql .= " ORDER BY av.date DESC, av.start_time DESC";

        // 2. Eksekusi dengan Query Binding (Prepared Statement)
        // Tanda tanya (?) akan digantikan oleh nilai di dalam array secara aman
        $query = $this->db->query($sql, $params);
        
        // 3. Kembalikan hasil
        return $query; 
    }

    public function getTopClass() 
    {
        $sql = "SELECT
                    t.code,
                    c.title,
                    c.price,
                    COUNT(dt.id) as total
                FROM detail_transaction AS dt
                JOIN transactions AS t ON dt.transaction_id = t.id
                JOIN classes AS c ON c.id = dt.class_id
                WHERE t.status = 'success'
                GROUP BY dt.class_id;";

        $query = $this->db->query($sql);
        
        return $query; 
    }

    public function getTotalDashboard($tables = [])
    {
       $counts = [];

        foreach ($tables as $table) {
            // Reset query builder untuk setiap iterasi
            $this->db->from($table);

            // Tambahkan kondisi khusus jika tabelnya adalah 'transaction'
            if ($table === 'transaction' || $table === 'transactions') {
                $this->db->where('status', 'success');
            }

            if ($table === 'users' || $table === 'userss') {
                $this->db->where('role_id', '1');
            }

            // Hitung jumlah barisnya
            $counts[$table] = $this->db->count_all_results();
        }

        return $counts;
    }
}
?>
