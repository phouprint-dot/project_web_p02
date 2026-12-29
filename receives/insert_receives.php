<?php
include('..\connect.php');
$prod_id=$_POST['prod_id'];
$r_qty=$_POST['r_qty'];
$r_amount=$_POST['r_amount'];
$r_bprice=$_POST['r_bprice'];
$remark=$_POST['remark'];
$sql="insert into receives(prod_id,r_qty,r_bprice,r_amount,r_date,r_time,remark)values('$prod_id','$r_qty','$r_bprice','$r_amount',curdate(),curtime(),'$remark')";
$insert=mysqli_query($conn,$sql);
it($insert){
    mysqli_query($conn,"UPDATE products SET qty=qty+'$r_qty',bprice='$r_bprice' WHERE prod_id='$prod_id'");
    echo"<script>
    swal.fire({
    title:'ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ !',
    icon:'success',
    showconfirmButton:false,
    timer:15000,
    });
    window.setTimeout(function(){
    location.reload()},1500);
    </script>";
}else{
    echo"<script>
    swal.fire({
    title:'ບັນທຶກຂໍ້ມູນລົ້ມເຫຼວ !',
    icon:'warning',
    showconfirmButton:false,
    timer:15000,
    });
    </script>";
}
?>