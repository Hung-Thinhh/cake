<?php
class CheckoutModel extends CI_Model
{
    public function addOrder($data)
    {
        $this->db->insert('dondathang', $data);
        if ($this->db->affected_rows() > 0) {
            // Dữ liệu đã được chèn thành công
            $insertedId = $this->db->insert_id();

            return $insertedId;
        } else {
            // Không có dữ liệu nào được chèn
            return false;
        }
    }
    public function addDetailOrder($data)
    {
        $this->db->insert('cthd', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            // Không có dữ liệu nào được chèn
            return false;
        }
    }
    public function Getinfo($id)
    {    $query = $this->db->get_where('dondathang', ['id_kh' => $id]);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            // Xử lý khi không có dữ liệu
            return $id;
        }
    }
}
