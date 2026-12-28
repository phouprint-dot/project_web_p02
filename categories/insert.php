<?php
include('..\connect.php');
mysqli_set_charset($conn,'utf8');
$cate_name=$_POST['cate_name'];
$remark=$_POST['remark'];
$select=mysqli_query($conn,"select *from categories where cate_name='$cate_name'");
$check=mysqli_num_rows($select);
if($cate_name=="" && $remark==""){
    echo"<>alert('ປ້ອນຂໍ້ມູນກ່ອນ');location='form_categories.php';</script>";
}else if($check){
    echo "<script>
    swal.fire({
                        
                        icon:'warning',
                        title:'ຂໍ້ມູນຊໍ້າກັນ',
                        text:'ກະລຸນາປ້ອນໃໝ່ອີກເທື່ອ',
                        confirmButtonText:'OK'
                    });
        </script>";
}else{
    $sql="insert into categories set
    cate_name='$cate_name',remark='$remark'";
    $insert=mysqli_query($conn,$sql);
    if($insert){
     

    }else{
         echo"<script>alert('ປ້ອນຂໍ້ມູນບໍ່ສຳເລັດ');location='form_categories.php';</script>";
         mysqli_error($conn);
    }
}
mysqli_close($conn);
?>