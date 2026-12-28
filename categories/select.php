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
            $('.delete').on('click',function(e){
                e.preventDefault();
                const href=$(this).attr('href');
                Swal.fire({
                    title:'ທ່ານຕ້ອງການລຶບແທ້ບໍ?',
                    text:'ທ່ານແນ່ໃຈແລ້ວບໍ',
                    icon:'question',
                    showCancelButton:true,
                    confirmButtonColor:'#fc0e22',
                    cancelButtonColor:'rgba(43, 11, 221, 0.96)',
                    
                    cancelButtonText:'ຍົກເລິກ',
                    confirmButtonText:'ລຶບ',
                }).then((result)=>{
                    if(result.isConfirmed){
                        document.location.href=href;
                    };
                });
            });
             $('.truncate').on('click',function(e){
                e.preventDefault();
                const href=$(this).attr('href');
                Swal.fire({
                    title:'ທ່ານຕ້ອງການລຶບແທ້ບໍ?',
                    text:'ທ່ານແນ່ໃຈແລ້ວບໍ',
                    icon:'question',
                    showCancelButton:true,
                    confirmButtonColor:'#fc0e22',
                    cancelButtonColor:'rgba(43, 11, 221, 0.96)',
                    
                    cancelButtonText:'ຍົກເລິກ',
                    confirmButtonText:'ລຶບ',
                }).then((result)=>{
                    if(result.isConfirmed){
                        document.location.href=href;
                    };
                });
            });
        })
    </script>
</head>
<body>
    <div class="container-fluid">
        <div class="card">
            <!-- card-header -->
            <div class="card-header bg-primary text-light text-center">
                    <h3>ປະເພດສິນຄ້າ</h3>
            </div>
            <!-- card-body -->
             <div class="card-body">
                <table class="table table-hover table-middle table-bordered table-striped">
                    <thead class="table-success text-light">
                        <tr>
                            <th>ລຳດັບ</th>
                            <th>ຊື່ປະເພດສິນຄ້າ</th>
                            <th>ໝາຍເຫດ</th>
                            <th>ແກ້ໄຂ</th>
                            <th>ລຶບ</th>
                           
                                
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $a=1;
                        while($data=mysqli_fetch_array($select)){
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $a;?></td>
                            <td><?php echo htmlspecialchars($data['cate_name']);?></td>
                            <td><?php echo htmlspecialchars($data['remark']);?></td>
                            <td>
                                <a href="update_cate.php?cate_id=<?php echo $data['cate_id'];?>" class="btn btn-secondary"><i class="fas fa-cog fa-spin text-dark"></i>ແກ້ໄຂ</a>
                            </td>
                            <td>
                                 <a href="delete.php?cate_id=<?php echo $data['cate_id'];?>" class="btn btn-warning delete"><i class="fas fa-trash "></i>ລຶບ</a>
                            </td>
                            
                        </tr>
                        <?php $a++;
                        }?>
                    </tbody>
                    
                         
                
                </table>
              
               <a href="truncate.php" class="btn btn-danger truncate"><i class="fas fa-edit"></i>ລ້າງຂໍ້ມູນທັງໝົດ</a>
              
               
               <a href="form_categories.php" class="btn btn-primary"><i class="fas fa-home"></i>ປ້ອນຂໍ້ມູນເພີ່ມ</a>
             </div>
             <div class="card-footer">
                <div class="show">

                </div>
             </div>
             <div class="col-md-4"></div>
        </div>
    </div>
</body>
</html>