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
    public function updateUser($id, $data)
    {
        $query = $this->db->update('user', $data, ['id' => $id]);
        return $query;
    }
    public function getMyorder($id)
    {
        $query = $this->db->select('dondathang.id as id , sanpham.ten_sp,dondathang.tinhtrang,cthd.soluong,dondathang.Tongtien')
            ->from('dondathang')
            ->join('cthd', 'dondathang.id = cthd.id_hd')
            ->join('sanpham', 'sanpham.id = cthd.id_sp')
            ->where('dondathang.id_kh', $id)
            ->order_by('dondathang.id', 'desc')
            ->get();
        if ($query->num_rows() > 0) {
            $result_array = $query->result_array();

            $final_result = array();
            foreach ($result_array as $row) {
                $id_hd = $row['id'];
                if (!isset($final_result[$id_hd])) {
                    $final_result[$id_hd] = array(
                        'id' => $id_hd,
                        'items' => array()
                    );
                }

                $final_result[$id_hd]['items'][] = array(
                    'ten_sp' => $row['ten_sp'],
                    'tinhtrang' => $row['tinhtrang'],
                    'soluong' => $row['soluong'],
                    'Tongtien' => $row['Tongtien']
                );
            }

            $final_result = array_values($final_result);

            // Dữ liệu gộp thành mảng duy nhất
            return $final_result;
        }
    }
}
