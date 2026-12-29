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
            $("#prod_id").keyup(function(){
                var prod_id=$("#prod_id").val();
            $.post("get_prod_name.php",{
                    prod_id:prod_id
                },
            function(output){
             $("#prod_name").val(output);
            });
             $.post("get_bprice.php",{
                    prod_id:prod_id
                },
            function(output){
             $("#r_bprice").val(output);
            });
            })
            $("#r_bprice").keyup(function(){
                var r_bprice=parseInt($("#r_bprice").val());
                var r_qty=parseInt($("#r_qty").val());
                var r_toltals=parseInt(r_bprice * r_qty) || 0;
                $("#r_amount").val(r_toltals);
            })
             $("#r_qty").keyup(function(){
                var r_bprice=parseInt($("#r_bprice").val());
                var r_qty=parseInt($("#r_qty").val());
                var r_toltals=parseInt(r_bprice * r_qty) || 0;
                $("#r_amount").val(r_toltals);
            })
            $("#send").click(function(){
                var prod_id=$("#prod_id").val();
                var r_qty=$("#r_qty").val();
                var r_bprice=$("#r_bprice").val();
                var r_amount=$("#r_amount").val();
                var remark=$("#remark").val();
                if(prod_id==""){
                    swal.fire({
                        title:'ກະລຸນາປ້ອນລະຫັດບາໂຄດກ່ອນ !',
                        icon:'warning',
                        showconfirmButton:false,
                        timer:15000,
                    })
                }else if(r_qty==""){
                    swal.fire({
                        title:'ກະລຸນາປ້ອນຈຳນວນ !',
                        icon:'warning',
                        showconfirmButton:false,
                        timer:15000,
                    })
                }else if(r_bprice==""){
                    swal.fire({
                        title:'ກະລຸນາປ້ອນລາຄາຊື້ !',
                        icon:'warning',
                        showconfirmButton:false,
                        timer:15000,
                    })
                }else if(remark==""){
                    swal.fire({
                        title:'ກະລຸນາປ້ອນໝາຍເຫດ !',
                        icon:'warning',
                        showconfirmButton:false,
                        timer:15000,
                    })
                }else{
            
                    $.post("insert_receives.php",{
                        prod_id:prod_id,
                        r_qty:r_qty,
                        r_bprice:r_bprice,
                        r_amount:r_amount,
                        remark:remark
                    },
                function(output){
                    $(".show").html(output)
                })
                }
            })
        })
    </script>
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="row ">
            <div class="col-md-4"></div>
            <div class="col-md-5">
                
                <div class="card ">
                    
                    <div class="card-header bg-dark text-light text-center">
                        <h3><span class="text-primary">ຟອມ</span>ບັນທຶກ<span class="text-warning">ນຳເຂົ້າ</span>ສິນຄ້າ</h3>
                    </div>
                    <div class="card-body">
                        <form action="insert_receives.php" method="post">
                            <div class="row justify-content-center">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="prod_id"><b>ລະຫັດສິນຄ້າ:</b></label>
                                        <input type="text" id="prod_id" name="prod_id" placeholder="ປ້ອນລະຫັດສິນຄ້າເຊັ່ນ: A201" class="form-control">
                                    </div>
                                     <div class="form-group">
                                        <label for="prod_name"><b>ຊື່ສິນຄ້າ:</b></label>
                                        <input type="text" id="prod_name" readonly placeholder="ຊື່ສິນຄ້າ" class="form-control">
                                    </div>
                                     <div class="form-group">
                                        <label for="r_qty"><b>ຈຳນວນ:</b></label>
                                        <input type="text" id="r_qty" placeholder="ປ້ອນຈຳນວນ" class="form-control">
                                    </div>
                                      </div>
                                        <div class="col-md-5">
                                     <div class="form-group">
                                        <label for="r_bprice"><b>ລາຄາຊື້:</b></label>
                                        <input type="text" id="r_bprice" placeholder="ປ້ອນລາຄາຊື່" class="form-control">
                                    </div>
                                     <div class="form-group">
                                        <label for="r_amount"><b>ລວມເປັນເງິນ:</b></label>
                                        <input type="text" id="r_amount" class="form-control" readonly>
                                    </div>
                                     <div class="form-group">
                                        <label for=""><b>ໝາຍເຫດ:</b></label>
                                        <textarea type="text" id="remark" placeholder="ໃສ້ໝາຍເຫດ ເຊັ່ນ: ສິນຄ້າເປັນແກັດ,ເປັນຂວດ" class="form-control"></textarea>
                                    </div>
                                      </div>
                                  <div class="text-center mt-3 form-group">
                                    <button type="button" id="send" class="btn btn-primary"><i class="fas fa-save text-light"></i>ບັນທຶກ</button>
                                    <button type="reset" id="reset" class="btn btn-danger"><i class="fas fa-redo text-light"></i>ລ້າງຂໍ້ມູນ</button>
                                  </div>
                                </div>
                            </div>
                          
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="show"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>