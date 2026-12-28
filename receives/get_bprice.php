<?php
include('..\connect.php');
$prod_id=$_POST['prod_id'];
$sql=mysqli_query($conn,"
select bprice from products where prod_id='$prod_id'");
$data=mysqli_fetch_array($sql);
if($data){
    echo $data['bprice'];
}else{
    echo"NO DATA";
}
?>