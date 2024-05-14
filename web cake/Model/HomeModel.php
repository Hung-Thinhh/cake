<?php
class HomeModel {
    public function laySpnew($conn,$page, $count)
    {
        $S = ($page - 1) * $count;
        $sql = "SELECT * FROM sanpham ORDER BY id DESC  LIMIT $count OFFSET $S ";
        $result =  $conn->query($sql);
        $rowCount = mysqli_num_rows(_query("SELECT * FROM sanpham ORDER BY id DESC"));
        return [$result, $rowCount];
    }
    public function CheckStudentID($conn, $student_code) {
        $sql = "SELECT * FROM student WHERE student_code = '$student_code'";
        return $conn->query($sql);
    }
    public function CheckUpdateStudentID($conn, $new_student_code) {
        $sql = "SELECT * FROM student WHERE student_code = '$new_student_code'";
        return $conn->query($sql);
    }
  
}
?>