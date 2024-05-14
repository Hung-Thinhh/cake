<?php 
class HomeController {
    public function add() {
        global $conn;
        if (isset($_POST['btn_add'])) {
            $student_code = $_POST['student_code'];
            $class = $_POST['class'];
            $name = $_POST['name'];

            $_SESSION['ss_name'] = $_POST['name'];
            $_SESSION['ss_student_code'] = $_POST['student_code'];
            $_SESSION['ss_class'] = $_POST['class'];

            // Kiểm tra xem tất cả các trường đã được nhập chưa
            if (empty($student_code) || empty($class) || empty($name)) {
                echo "<script>
                    Swal.fire({
                        position: 'center',
                        icon: 'warning',
                        title: 'Chưa nhập đủ thông tin',
                        showConfirmButton: false,
                        timer: 2000,
                        customClass: {
                            title: 'custom-alert-title'
                        }
                    });
                    </script>";
            } 
            else {
                require "Models/StudentModel.php";
                $studentModel = new StudentModel();
                if ($studentModel->CheckStudentID($conn, $student_code)->num_rows > 0) {
                    echo "<script>
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: 'Mã giảng viên $student_code đã tồn tại',
                            showConfirmButton: false,
                            timer: 2000,
                            customClass: {
                                title: 'custom-alert-title'
                            }
                        });
                        </script>";
                } 
                else {
                    $studentModel->AddStudent($conn, $name, $student_code, $class);
                    if($studentModel) {
                        unset($_SESSION['ss_class']);
                        unset($_SESSION['ss_student_code']);
                        unset($_SESSION['ss_name']);
                        echo "<script>
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Thêm giảng viên thành công',
                                showConfirmButton: false,
                                timer: 2000,
                                customClass: {
                                    title: 'custom-alert-title'
                                }
                            });
                            </script>";
                    } 
                }
            }
        }
    }
    
}
?>