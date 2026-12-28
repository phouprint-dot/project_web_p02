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
            $('.search').keyup(function(){
                var search=$('.search').val();
                $.post("data_search.php",{
                    search:search
                },
            function(output){
                $('.table').html(output);
            })
            })
        })
    </script>
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="card">
            <div class="card-header bg-success text-light ">
                
                <h3 class="text-center"><i class="fas fa-search text-dark "></i>ລາຍງານຂໍ້ມູນ <span class="text-warning"> ສິນຄ້າ</span></h3>
                 <a href="form_products.php" class="btn btn-primary"><i class="fas fa-home text-warning"></i>ເພີ່ມຂໍ້ມູນ</a>
            </div>
            <div class="card-body">
                <input type="text" placeholder="ປ່ອນລະຫັດ ຊື່ສິນຄ້າ ເພື່ອຄົ້ນຫາ" id="search" name="search" class="form-control search">
                <table class="table table-hover table-middle table-striped table-bordered">
                    
                    <thead>
                        <tr>
                            <th class="bg-success text-light">ລຳດັບ</th>
                            <th class="bg-success text-light">ລະຫັດບາໂຄດ</th>
                            <th class="bg-success text-light">ຊື່ປະເພດສິນຄ້າ</th>
                            <th class="bg-success text-light">ຊື່ສິນຄ້າ</th>
                            <th class="bg-success text-light">ຈຳນວນ</th>
                            <th class="bg-success text-light">ລາຄາຊື້</th>
                            <th class="bg-success text-light">ລາຄາຂາຍ</th>
                            <th class="bg-info text-light">ໝາຍເຫດ</th>
                            <th class="bg-warning ">ແກ້ໄຂ</th>
                            <th class="bg-danger">ລຶບ</th>
                        </tr>
                    </thead>
                    <?php
                    include('..\connect.php');
                    $sql="select a.cate_name,b.prod_name,b.prod_id,b.qty,b.bprice,b.sprice,b.remark 
                    from categories as a,products as b where a.cate_id=b.cate_id";
                    $select=mysqli_query($conn,$sql);
                    $a=1;
                    while($row=mysqli_fetch_array($select)){
                    
                    ?>
                    <tbody>
                        <tr>
                            <td class="text-center"><?php echo $a;?></td>
                            <td><?php echo $row['prod_id'];?></td>
                            <td><?php echo $row['cate_name'];?></td>
                            <td><?php echo $row['prod_name'];?></td>
                            <td><?php echo $row['qty'];?></td>
                            <td><?php echo $row['bprice'];?></td>
                            <td><?php echo $row['sprice'];?></td>
                            <td><?php echo $row['remark'];?></td>
                            <td>
                                <a href="update_prod.php?prod_id=<?php echo $row['prod_id'];?>" class="btn btn-warning"><i class="fas fa-cog fa-spin text-dark"></i>ແກ້ໄຂ</a>
                            </td>
                            <td>
                                <a href="delete_prod.php?prod_id=<?php echo $row['prod_id'];?>" class="btn btn-danger"><i class="fas fa-trash text-light">ລຶບ</i></a>
                            </td>
                        </tr>
                    </tbody>
                    <?php
                    $a++;}
                    ?>
                </table>
                <div class="col-md-4">
                    <div class="show"></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>