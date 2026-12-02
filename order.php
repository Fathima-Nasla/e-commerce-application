<?php
$pname=$_POST['pname'];
$price=$_POST['price'];
$quantity=$_POST['quantity'];
$total=$_POST['total'];
$option=$_POST['option'];
$cname=$_POST['cname'];
$cnumber=$_POST['cnumber'];
$exdate=$_POST['exdate'];
$cvv=$_POST['cvv'];

$con=mysqli_connect("localhost","root","","naslaproject");
if($con){
    echo "connection success"."<br>";
}else{
    echo "connection failed","<br>";
}

$res=mysqli_query($con,"insert into order_form values('$pname','$price','$quantity','$total','$option','$cname','$cnumber','$exdate','$cvv')");
if($res){
    echo "save success"."<br>";
}else{
    echo "save failed"."<br>";
}
?>