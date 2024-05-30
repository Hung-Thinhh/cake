<?php
class HomeModel extends CI_Model
{
    public function getcc($page, $count)
    {
        $S = ($page - 1) * $count;
        $result = $this->db
            ->select('*')
            ->from('sanpham')
            ->order_by('id', 'DESC')
            ->limit($count, $S)
            ->get()
            ->result();
        $rowCount = $this->db
            ->count_all_results('sanpham');
            return array('result' => $result, 'rowCount' => $rowCount);
    }
    public function getTopRated()
    {
        $result = $this->db
            ->select('*')
            ->from('sanpham')
            ->order_by('luot_ban', 'DESC')
            ->limit(3, 0)
            ->get()
            ->result();
       
            return $result;
    }
    public function getSelling()
    {$this->db->select('sanpham.*');
        $this->db->from('sanpham');
        $this->db->join('nhanxet', 'nhanxet.id_sp = sanpham.id');
        $this->db->group_by('sanpham.id');
        $this->db->order_by('nhanxet.rating', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
}
