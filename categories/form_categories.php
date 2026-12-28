                            <?php
                            include('..\connect.php');
                            mysqli_set_charset($conn,'utf8');
                            $select=mysqli_query($conn,"select *from categories");
                            $select_count=mysqli_query($conn,"select count(*)from categories");
                            if(!$select && !$select_count){
                                die("Query Error:".htmlspecialchars(mysqli_error($conn)));
                            }
                            $count=mysqli_fetch_array($select_count);
                            
                            ?>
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
            $("#submit").click(function(){

            
                var name=$("#cate_name").val();
                var remark=$("#remark").val();
               
                if(name==""){
                 
                    swal.fire({
                        
                        title:"ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
                        icon:'error',
                        text:'ປ້ອນຂໍ້ມູນກ່ອນ...',
                        confirmButtonText:'OK',
                    });
                
                }else{
                    
                       swal.fire({
                        title:"ທຳການັນທຶກຂໍ້ມູນສຳເລັດ",
                        icon:'success',
                        text:'ຂໍ້ມູນໄດ້ຖືກເພີ່ມເຂົ້າໄປໃນຕາຕະລາງແລ້ວ',
                        confirmButtonText:'OK',
                        showconfirmButon:true,
                        
                    }).then((result)=>{
                        if(result.isConfirmed){
                            document.location='select.php';
}
                    })
                 
                    $.post('insert.php',{
                        cate_name:name,
                        remark:remark
                    },
                function(output){
                    $(".show").html(output);
                });
                };
                })
                $("#home").click(function(){
                    document.location='select.php';
                })
                
            });

           


    </script>
</head>
<body class="bg-secondary">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-info text-ligth">
                        <h3 class="text-center">ຟອມປ້ອນປະເພດສິນຄ້າ</h3>
                    </div>

                        <div class="card-body">
                            <form action="insert.php" method="POST">
                                <div class="row">
                                    <div class="form-group">
                                        <label for=""><b>ຊື່ປະເພດສິນຄ້າ:</b></label>
                                        <input type="text" id="cate_name" name="cate_name" placeholder="ປ້ອນຊື່ປະເພດສິນຄ້າ..." class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label for=""><b>ໝາຍເຫດ:</b></label>
                                        <textarea type="text" id="remark" name="remark" placeholder="ປ້ອນຄວາມຄິດເຫັນ..." class="form-control"></textarea>

                                    </div>

                                    <div class="footer py-5 text-center mt3 mb-4">
                                        <button class="btn btn-outline-primary" id="submit" type="button" ><i class="fas fa-save"></i>ບັນທຶກ</button>
                                    
                                  
                                        <button class="btn btn-outline-danger" id="reset" type="reset" ><i class="fas fa-redo fa-spin"></i>ລ້າງຂໍ້ມູນ</button>
                                        
                                
                                        <button class="btn btn-outline-primary" id="home" type="button" ><i class="fas fa-home"></i>ກັບໜ້າຫຼັກ</button>
                                        
                                    </div>
                                </div>
                            </form>
                        </div>
                </div>
            </div>
      
            </div>
        </div>
                            <div class="col-md-5">
                                <div class="show"></div>
                            </div>
        </div>
    </div>
</body>
</html>