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
        
               $.post("edit_prod.php",
                {
                    prod_id:prod_id,
                    prod_name:prod_name,
                    qty:qty,
                    bprice:bprice,
                    sprice:sprice,
                    cate_id:cate_id,
                    remark:remark
                },function(output){
                    $(".show").html(output);
                }
               )
            })
        })
    </script>
</head>
<body>
    <?php
    include('..\connect.php');
    $prod_id=$_GET['prod_id'];
    $sql="select a.cate_id,a.cate_name,b.prod_name,b.prod_id,b.qty,b.bprice,b.sprice,b.remark 
    from categories as a,products as b where a.cate_id=b.cate_id and b.prod_id='$prod_id'";
    $update=mysqli_query($conn,$sql);
    $data=mysqli_fetch_array($update);

    ?>
   <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-warning text-light text-center">
                        <h3><i class="fas fa-spin fa-cog text-dark"></i>ຟອມແກ້ໄຂສິນຄ້າ</h3>
                    </div>
                    <div class="card-body">
                        <form action="edit_prod.php" method="POST">
                            <div class="row">
                                <div class="">
                                    <div class="form-group mb-3">
                                        <label for="prod_id"><b>ລະຫັດໂຄດ:</b></label>
                                        <input type="text" id="prod_id" name="prod_id" class="form-control" value="<?php echo $data['prod_id'];?>">
                                    </div>

                                  <div class="form-group mb-2">
                                        <label for="cate_id"><b>ຊື່ປະເພດສິນຄ້າ</b></label>
                                        <select name="cate_id" id="cate_id" class="form-control">
                                            <option value="">ເລືອກປະເພດສິນຄ້າ</option>
                                            <?php
                                            $cate=mysqli_query($conn,"select*from categories");
                                            while($row=mysqli_fetch_array($cate)){
                                                $selected=($row['cate_id'] == $data['cate_id'])
                                                ? 'selected':'';
                                                echo"<option value='{$row['cate_id']}'$selected>{$row['cate_name']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="prod_name"><b>ຊື່ສິນຄ້າ:</b></label>
                                        <input type="text" id="prod_name" name="prod_name" class="form-control" value="<?php echo $data['prod_name'];?>">
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="qty"><b>ຈຳນວນສິນຄ້າ:</b></label>
                                        <input type="text" id="qty" name="qty" class="form-control" value="<?php echo $data['qty'];?>">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="bprice"><b>ລາຄາຊື້:</b></label>
                                        <input type="text" id="bprice" name="bprice" class="form-control" value="<?php echo $data['bprice'];?>">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="sprice"><b>ລາຄາຂາຍ:</b></label>
                                        <input type="text" id="sprice" name="sprice" class="form-control" value="<?php echo $data['sprice'];?>">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="remark"><b>ໝາຍເຫດ:</b></label>
                                        <textarea type="text" id="remark" name="remark" class="form-control" value="<?php echo $data['remark'];?>"><?php echo $data['remark'];?></textarea>
                                    </div>
                                </div>
                                <div class="form-group md-5">
                                <button class="btn btn-primary" type="button" id="send">
                                    <i class="fas fa-save"></i>ບັນທຶກ
                                </button>

                                 <button class="btn btn-danger" type="reset" id="reset">
                                    <i class="fas fa-trash"></i>ລ້າງຂໍ້ມູນ
                                </button>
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
 