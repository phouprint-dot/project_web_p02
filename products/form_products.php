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
        $("#send").click(function(){
               var prod_id=$("#prod_id").val();
               var prod_name=$("#prod_name").val();
               var qty=$("#qty").val();
               var bprice=$("#bprice").val();
               var sprice=$("#sprice").val();
               var cate_id=$("#cate_id").val();
               var remark=$("#remark").val();
                if(prod_id==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                }else if(prod_name==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                }else if(qty==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                }else if(bprice==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                }else if(sprice==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                }else if(cate_id==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                }else if(remark==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                }else{
                    $.post("insert_prod.php",{
                        prod_id:prod_id,
                        prod_name:prod_name,
                        qty:qty,
                        bprice:bprice,
                        sprice:sprice,
                        cate_id:cate_id,
                        remark:remark
                    },
                function(output){
                    $(".show").html(output);
                }
            );
                };
                })
        })
    </script>
</head>
<body class="bg-secondary">
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-info text-light text-center">
                        <h3>ຟອມປ້ອນຊື່ສິນຄ້າ</h3>
                    </div>
                    <div class="card-body">
                        <form action="insert_prod.php" method="POST">
                            <div class="row">
                                <div class="">
                                    <div class="form-group mb-3">
                                        <label for="prod_id"><b>ລະຫັດໂຄດ:</b></label>
                                        <input type="text" id="prod_id" name="prod_id" class="form-control" placeholder="ປ້ອນບາໂຄດ 10011H4J..." require>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="cate_id"><b>ປະເພດສິນຄ້າ:</b></label>
                                        <select name="cate_id" id="cate_id" name="cate_id" class="form-control">
                                            <option value="" class="fw-light">ເລືອກປະເພດສິນຄ້າ</option>
                                            <?php
                                            include('..\connect.php');
                                            $sql=mysqli_query($conn,"select*from categories");
                                            
                                            while($data=mysqli_fetch_array($sql)){
                                            ?>
                                            <option value="<?php echo $data['cate_id'];?>" class="fw-bolder text-info"><?php echo $data['cate_name'];?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="prod_name"><b>ຊື່ສິນຄ້າ:</b></label>
                                        <input type="text" id="prod_name" name="prod_name" class="form-control" placeholder="ປ້ອນຊື່ສິນຄ້າ..." require>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="qty"><b>ຈຳນວນສິນຄ້າ:</b></label>
                                        <input type="text" id="qty" name="qty" class="form-control" placeholder="ຈຳນວນສິນຄ້າ.." require>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="bprice"><b>ລາຄາຊື້:</b></label>
                                        <input type="text" id="bprice" name="bprice" class="form-control" placeholder="ປ້ອນລາຄາຊຶ້.." require>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="sprice"><b>ລາຄາຂາຍ:</b></label>
                                        <input type="text" id="sprice" name="sprice" class="form-control" placeholder="ປ້ອນລາຄາຂາຍ..">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="remark"><b>ໝາຍເຫດ:</b></label>
                                        <textarea type="text" id="remark" name="remark" class="form-control" placeholder="ໝາຍເຫດ.."></textarea>
                                    </div>
                                </div>
                                <div class="form-group md-5">
                                <button class="btn btn-primary" type="button" id="send">
                                    <i class="fas fa-save"></i>ບັນທຶກ
                                </button>

                                 <button class="btn btn-danger" type="reset" id="reset">
                                    <i class="fas fa-trash"></i>ລ້າງຂໍ້ມູນ
                                </button>
                                 <a href="select_prod.php" class="btn btn-secondary"><i class="fas fa-search text-dark"></i>ໜ້າລາຍງານຂໍ້ມູນ</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="show"></div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>