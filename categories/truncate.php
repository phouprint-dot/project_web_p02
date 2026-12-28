<?php
include('..\connect.php');
$sql="TRUNCATE TABLE categories";
$resut=mysqli_query($conn,$sql);
mysqli_close($conn);

?>