<?php
class LoaiModel extends CI_Model
{
    public function getloai()
    {
        $query = $this->db->get('loai');
        return $query->result();
    }
    public function getloaiById($id)
    {
        $query = $this->db->get_where('loai', ['id' => $id]);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            // Xử lý khi không có dữ liệu
            return $id;
        }
    }
    public function updateloai($id,$data){
        $query = $this->db->update('loai',$data,['id'=>$id]);
        return $query;
    }
    public function createloai( $data)
    {
        $query = $this->db->insert('loai', $data);
        return $query;
    }
}