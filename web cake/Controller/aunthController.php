<?php
class HomeController
{
    public function login()
    {
        global $conn;
        $response = null;
        if (isset($_POST['action']) && $_POST['action'] == 'login') {

            $username = $_POST['username'];
            $password = $_POST['password'];
            require "../../Model/AunthModel.php";
            $aunthModel = new AunthModel();
            $result = $aunthModel->login($conn, $username);

            // Kiểm tra giá trị trả về
            if ($result->num_rows > 0) {
                $row = mysqli_fetch_assoc($result);

                if (password_verify($password, $row['pass'])) {
                    // Tạo cookie với tên người dùng
                    setcookie('user', $username, time() + (86400 * 30), "/"); // Cookie tồn tại trong 30 ngày
                    // $ten = $_COOKIE['user'];
                    // $sql = "SELECT quyen FROM user WHERE ten='$username'";
                    // $after = _query($sql);
                    if ($row['quyen'] == 0) {
                        // header('location:./index.php');

                        $response = array("success" => true, "message" => "admin", "res" =>$row['pass']);
                    } else {
                        // header('location:./index.php');
                        $response = array("success" => true, "message" => "user.", "res" => $row['pass']);
                    }
                } else {
                    
                    $response = array("success" => false, "message" => "Thông tin đăng nhập không chính xác.", "res" => $row['pass']);
                }
            } else {
                echo $result;
                $response = array("success" => false, "message" => "Thông tin đăng nhập không chính xác.", "res" => mysqli_fetch_assoc($result));
            }
        }
        header("Content-Type: application/json");
        echo json_encode($response);
        exit;
    }
}
