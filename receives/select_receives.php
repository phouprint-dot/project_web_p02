<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include('..\connect.php');
    $re=mysqli_query($conn,"
    select a.r_id,b.prod_id,b.prod_name,a.r_qty,a.r_bprice,a.r_amount,a.r_date,a.r_time,a.remark,
    from receives as a,products as b where a.prod_id=")
    ?>
    <div class="container-fluid mt-4">
        <div class="card">
            <div class="card-header text-center bg-success">
                <h4>ລາຍງານຂໍ້ມູນນຳເຂົ້າສິນຄ້າ</h4>

            </div>
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-4">
                    ວັນທີເລີ່ມຕົ້ນ
                    <input type="date" id="datel1" class="form-control">
                </div>
                 <div class="col-md-4">
                    ວັນທີສິ້ນສຸດ
                    <input type="date" id="datel2" class="form-control">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success mt-4">
                        <i class="fas fa-search"></i>ຄົ້ນຫາ
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="show_search">
                            <table class="table table-bordered table-striped table-hover table-middle">
                                <thead>
                                    <tr>
                                        <th class="bg-success text-light">ລຳດັບ</th>
                                        <th class="bg-success text-light">ລະຫັດສິນຄ້າ</th>
                                        <th class="bg-success text-light">ຊື່ສິນຄ້າ</th>
                                        <th class="bg-success text-light">ຈຳນວນ</th>
                                        <th class="bg-success text-light">ລາຄາຊື້</th>
                                        <th class="bg-success text-light">ເງິນລວມ</th>
                                        <th class="bg-success text-light">ວັນທີ ແລະ ເວລານຳເຂົ້າ</th>
                                        <th class="bg-warning text-light">ໝາຍເຫດ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php
                                        
                                        ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>