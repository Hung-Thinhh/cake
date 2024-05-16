<?php
class CartModel extends CI_Model
{

    public function addCart($id, $count,$iduser)
    {
        $cart = $this->db->get_where('cart', ['id_user' => $iduser])->result_array();

        foreach ($cart as $row) {
            if ($row['id_user'] == $iduser && $row['id_sp'] == $id) {
                $current_count = $row['soluong'] + $count;
                $this->db->where(['id_user' => $iduser, 'id_sp' => $id])
                    ->update('cart', ['soluong' => $current_count]);
                return true;
            }
        }

        $data = [
            'id_sp' => $id,
            'soluong' => $count,
            'id_user' => $iduser,
            'id_Size' => '1'
        ];

        $this->db->insert('cart', $data);
        return true;
    }
    public function getCart($id)
    {
        $this->db->select('cart.soluong, sanpham.anh, sanpham.id, sanpham.gia, sanpham.ten_sp');
        $this->db->from('cart');
        $this->db->join('sanpham', 'cart.id_sp = sanpham.id');
        $this->db->where('cart.id_user', $id);
        $this->db->group_by('sanpham.id'); // Loại bỏ các bản ghi trùng lặp dựa trên id của sản phẩm
        $query = $this->db->get();
        return $query->result();
    }
}
