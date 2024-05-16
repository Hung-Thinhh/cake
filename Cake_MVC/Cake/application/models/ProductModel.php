<?php
class ProductModel extends CI_Model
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
    public function getProductsByCategoryId($id_sanpham, $n) {
        $this->db->select('id_loai');
        $this->db->from('sanpham');
        $this->db->where('id', $id_sanpham);
        $query = $this->db->get();
        $result = $query->row();
        $id_loai = $result->id_loai;
        
        $this->db->select('sanpham.id, ten_sp, anh, gia, id_loai');
        $this->db->from('sanpham');
        $this->db->where('id_loai', $id_loai);
        $this->db->limit($n);
        $query = $this->db->get();
        return $query->result();
    }
}
