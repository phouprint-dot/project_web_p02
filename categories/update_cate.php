<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="../icon/css/all.min.css">
    <link rel="stylesheet" href="..\bootstrap-5.3.8-dist\css\bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="..\jquery.js"></script>
    <script src="../sweetalert/dist/sweetalert2.all.js"></script>
    <script>
        $(function(){

            $("#sen").click(function(){
        
                var a=$("#cate_id").val();
                var n=$("#cate_name").val();
                var r=$("#remark").val();
                if(n==""){
                    swal.fire({
                        position:'top',
                        icon:'error',
                        title:'ປ້ອນຂໍ້ມູນກ້ອນ',
                        showconfirmButton:false,
                        timer:'2000'
                    })
                }else{
                    swal.fire({
                        position:'top',
                        icon:'success',
                        title:'ແກ້ໄຂຂໍ້ມູນສຳເລັດ',
                        text:'ກົດ OK ເພື່ອກັບໄປໜ້າສະແດງຂໍ້ມຸນ',
                        confirmButtonText:'OK',
                        showconfirmButon:false,
                        confirmButtonColor:'#070c4e',
                       
                    }).then((result)=>{
                        if(result.isConfirmed){
                            document.location='select.php';
}
                    })
                  $.post("edit.php",{
                    id:a,
                    name:n,
                    remark:r
                  },
                function(output){
                    $(".row").html(output);
                })

                }
            })
        })
    </script>
</head>
<body>
    <?php
    include('..\connect.php');
    $cate_id=$_GET['cate_id'];
    $sql=mysqli_query($conn,"select *from categories where cate_id='$cate_id'");
    $update=mysqli_fetch_array($sql);
    ?>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-center bg-info text-light">
                        <h3>ຟອມແກ້ໄຂປະເພດສິນຄ້າ</h3>
                    </div>

                    <div class="card-body">
                        <form action="edit.php" method="POST">
                            <div class="row">
                                <div class="form-group mb-4">
                                    
                                    <label for="cate_id"><b>ແກ້ໄຂປະເພດສິນຄ້າ:</b></label>
                                    <input type="text" class="form-control" id="cate_id" value="<?php echo $update['cate_id']??'';?>">
                                </div>
                                <div class="form-group mb-4">
                                    
                                    <label for="cate_name"><b>ແກ້ໄຂປະເພດສິນຄ້າ:</b></label>
                                    <input type="text" class="form-control" id="cate_name" value="<?php echo $update['cate_name']??'';?>">
                                </div>

                                 <div class="form-group mb-4">
                                   
                                    <label for="remark"><b>ໝາຍເຫດ:</b></label>
                                    <input type="text" name="remark" class="form-control" id="remark" value="<?php echo $update['remark']??'';?>">
                                </div>
                                <div class="form-gorup text-center mb-4">
                                   
                                    <a href="edit.php?cate_id=<?php echo $data['cate_id'];?>" class="btn btn-outline-success" id="sen" type="button"><i class="fas fa-edit"></i>ແກ້ໄຂ</a>
                                     <a href="select.php" class="btn btn-outline-primary" role='button'><i class="fas fa-arrow-circle-right"></i>ກັບຄືນ</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col md-4">
                    <div class="show"></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>