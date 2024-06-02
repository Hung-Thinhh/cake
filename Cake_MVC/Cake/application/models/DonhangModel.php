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
        $query = $query = $this->db->select('dondathang.* , sanpham.*,dondathang.tinhtrang,cthd.soluong,dondathang.Tongtien')
        ->from('dondathang')
        ->join('cthd', 'dondathang.id = cthd.id_hd')
        ->join('sanpham', 'sanpham.id = cthd.id_sp')
        ->where('dondathang.id', $id)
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
                        'Ngaydathang' => $row['Ngaydathang'],
                        'hoten' =>  $row['hoten'],
                        'diachi' =>  $row['diachi'],
                        'SDT' =>  $row['SDT'],
                        'Tongtien' =>  $row['Tongtien'],
                        
                        'items' => array()
                    );
                }

                $final_result[$id_hd]['items'][] = array(
                    'ten_sp' => $row['ten_sp'],
                    'anh' => $row['anh'],
                    'gia' => $row['gia'],
                    'soluong' => $row['soluong'],
                );
            }

            $final_result = array_values($final_result);

            // Dữ liệu gộp thành mảng duy nhất
            return $final_result;
        } else {
            // Xử lý khi không có dữ liệu
            return $id;
        }
    }
    public function updatedonhang($id,$data){
        $query = $this->db->update('dondathang',$data,['id'=>$id]);
        return $query;
    }
    public function duyetDon($id)
    {
        $query = $this->db->update('dondathang', ['tinhtrang'=>'Đã xác nhận'], ['id' => $id]);
        return $query;
    }
    public function kduyetDon($id)
    {
        $query = $this->db->update('dondathang', ['tinhtrang'=>'Từ chối'], ['id' => $id]);
        return $query;
    }
}