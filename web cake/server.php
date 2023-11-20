<?php include('../../../web cake/function.php') ;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
  $id = $_POST['id'];
  $count = $_POST['count'];
  $result = themvaogiohang(31, 1);
  if($result && mysqli_affected_rows($conn) > 0){
    echo 'hahaha';
  }else{
    echo 'huhuhu';
  }
};
?>