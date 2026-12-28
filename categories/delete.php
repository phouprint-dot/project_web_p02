<?php
include('..\connect.php');
$cate_id=$_GET['cate_id'];
$delete=mysqli_query($conn,"DELETE FROM categories WHERE cate_id='$cate_id'");
if($delete){
    echo"<script>location='select.php';</script>;";
}else{
    mysqli_error($conn);
};
mysqli_close($conn);
?>