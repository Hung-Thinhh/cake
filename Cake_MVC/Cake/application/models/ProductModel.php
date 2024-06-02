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
    public function updateProduct($id, $data)
    {
        $query = $this->db->update('sanpham', $data, ['id' => $id]);
        return $query;
    }
    public function createProduct( $data)
    {
        $query = $this->db->insert('sanpham', $data);
        return $query;
    }
    public function banProduct($id)
    {
        $query = $this->db->update('sanpham', ['trangthai'=>'1'], ['id' => $id]);
        return $query;
    }
    public function unbanProduct($id)
    {
        $query = $this->db->update('sanpham', ['trangthai'=>'0'], ['id' => $id]);
        return $query;
    }
    public function getProductsByCategoryId($id_sanpham, $n)
    {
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
    public function getAllProduct($page, $count)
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

    public function countAllProduct()
    {
        return $this->db->count_all('sanpham');
    }
    public function countAllProductByCate($id)
    {
        $this->db->where('id_loai', $id);
        $this->db->from('sanpham');
        return $this->db->count_all_results();
    }

    public function getAllProductPagination($limit, $start)
    {
        $this->db->limit($limit, $start);
        $query = $this->db->get_where('sanpham', ['trangthai' => 0]);
        return $query->result();
    }

    public function getAllProductByCatePagination($id, $limit, $start)
    {
        $this->db->limit($limit, $start);
        $query = $this->db->select('loai.mota as titleloai,sanpham.*')
            ->from('loai')
            ->join('sanpham', 'sanpham.id_loai = loai.id')
            ->where('loai.id', $id)
            ->where('sanpham.trangthai =', 0)
            ->get();
        return $query->result();
    }
    public function getAllProductByCatePaginationGia($type, $id, $limit, $start)
    {
        $this->db->limit($limit, $start);
        $query = $this->db->select('loai.mota as titleloai,sanpham.*')
            ->from('loai')
            ->join('sanpham', 'sanpham.id_loai = loai.id')
            ->where('loai.id', $id)
            ->where('sanpham.trangthai =', 0)
            ->order_by('gia', $type)
            ->get();
        return $query->result();
    }
    public function getAllProductSortLowPagination($limit, $start)
    {
        $this->db->limit($limit, $start);
        $query = $this->db->select('*')
            ->from('sanpham')
            ->where('trangthai', 0)
            ->order_by('gia', 'ASC')
            ->get();
        return $query->result();
    }
    public function getCateTitle($id)
    {
        $query = $this->db->get_where('loai', ['id' => $id]);
        return $title = $query->row()->mota;
    }

    public function getCategory()
    {
        $this->db->select('id, ten_loai, mota'); // Thay field1, field2 bằng tên các trường bạn muốn lấy
        $query = $this->db->get('loai');
        return $query->result();
    }
    public function getSearchSP($key,$limit, $start)
    {
        $this->db->limit($limit, $start);
        $query = $this->db->select('*')
        ->from('sanpham')
        ->like('ten_sp',$key)
        ->get();
        return $query->result();
    }
    public function searchProductByCatePaginationGia($type,$key, $limit, $start)
    {
        $this->db->limit($limit, $start);
        $query = $this->db->select('*')
        ->from('sanpham')
        ->like('ten_sp',$key)
        ->order_by('gia', $type)
        ->get();
        return $query->result();
    }
}
