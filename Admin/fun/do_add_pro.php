<?php

include("conn.php");

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);



$name =$_POST['name'];
$price =$_POST['price'];
$count =$_POST['count'];
$descr =$_POST['descr'];
// $image =$_POST['image'];
$category =$_POST['category'];
$brand =$_POST['brand'];



$img_name = $_FILES['image']['name'];
$img_tmp = $_FILES['image']['tmp_name'];
$img_size = $_FILES['image']['size'];
// echo $img_name;


$img_exp = explode("." ,$img_name); 

$img_ext = end($img_exp);
// print_r($img_ext);
$allow_ext = ['jpg', 'jpeg', 'png', 'wepb', 'gif'];

if (!in_array($img_ext , $allow_ext)) {
   echo"image type error";
   exit();
}
if ($img_size > 30000000 ) {
   echo "file is too large";
   exit();
}


$new_img_name = time() . rand(1 , 1000) . $img_name;
echo $new_img_name ;


move_uploaded_file($img_tmp , "../img/$new_img_name");


$insert = "INSERT INTO products(name, price,img, cat, brand, count, `desc`) VALUES ('$name','$price','$new_img_name','$category','$brand','$count','$descr')";

$conn -> query($insert);

header("location:../products.php");
