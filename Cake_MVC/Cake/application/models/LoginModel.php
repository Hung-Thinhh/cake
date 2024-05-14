<?php
    class LoginModel extends CI_Model{
        public function checkLogin ($username){
            $query = $this->db->where('ten', $username)->get('user');
            return $query;
        }
    }
?>