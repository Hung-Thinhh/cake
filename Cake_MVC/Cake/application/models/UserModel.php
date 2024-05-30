<?php
class UserModel extends CI_Model
{
    public function getUser()
    {
        $query = $this->db->get('user');
        return $query->result();
    }
    public function getUserById($id)
    {
        $query = $this->db->get_where('user', ['id' => $id]);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            // Xử lý khi không có dữ liệu
            return $id;
        }
    }
    public function updateUser($id,$data){
        $query = $this->db->update('user',$data,['id'=>$id]);
        return $query;
    }
}