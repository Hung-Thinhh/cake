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
}
