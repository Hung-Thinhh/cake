<?php
class ChitietspModel extends CI_Model
{
    public function getProduct()
    {
        $query = $this->db->get('sanpham');
        return $query->result();
    }
    public function getProductById($id)
    {
        $query = $this->db->get_where('sanpham', ['id' => $id]);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            // Xử lý khi không có dữ liệu
            return $id;
        }
    }
    public function updateProduct($id,$data){
        $query = $this->db->update('sanpham',$data,['id'=>$id]);
        return $query;
    }
}
