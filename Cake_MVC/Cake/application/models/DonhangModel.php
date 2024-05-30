<?php
class DonhangModel extends CI_Model
{
    public function getdonhang()
    {
        $query = $this->db->get('dondathang');
        return $query->result();
    }
    public function getdonhangById($id)
    {
        $query = $this->db->get_where('dondathang', ['id' => $id]);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            // Xử lý khi không có dữ liệu
            return $id;
        }
    }
    public function updatedonhang($id,$data){
        $query = $this->db->update('dondathang',$data,['id'=>$id]);
        return $query;
    }
}