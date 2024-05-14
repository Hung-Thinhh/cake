<?php
class AunthModel {
    public function login($conn,$username)
    {
        $query = "SELECT * FROM user WHERE ten = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }
  
  
}
?>