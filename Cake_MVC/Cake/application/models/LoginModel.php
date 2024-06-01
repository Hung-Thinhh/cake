<?php
    class LoginModel extends CI_Model{
        public function checkLogin ($username){
            $query = $this->db->where('ten', $username)->get('user');
            return $query;
        }
        public function is_username_unique($username) {
            $this->db->where('ten', $username);
            $query = $this->db->get('user');
            return $query->num_rows() == 0;
        }
    
        public function is_phone_unique($sdt) {
            $this->db->where('sdt', $sdt);
            $query = $this->db->get('user');
            return $query->num_rows() == 0;
        }
    
        public function NewCustomer($data) {
            $this->db->insert('user', $data);
            $insert_id = $this->db->insert_id(); // Lấy ID của bản ghi vừa thêm vào
            $this->db->where('id', $insert_id);
            $query = $this->db->get('user');
            return $query; // Trả về dữ liệu của người dùng mới tạo
        }
    }
?>