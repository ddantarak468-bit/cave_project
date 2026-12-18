<?php
$id = $_GET['id'];

$select = "SELECT * FROM products WHERE id = '$id'";

$result = $conn -> query($select);

$product = $result ->fetch_assoc();


?>


<form action="fun/do_edit_pro.php?id=<?=$id?>" method="POST" enctype="multipart/form-data">

     <div class="form-group">
       <label for="name" style="font-weight: bold ;">product name :</label>
       <input type="text" class="form-control" name="name" value="<?= $product['name']?>">
     </div>

     <div class="form-group">
       <label for="price" style="font-weight: bold ;">Price :</label>
       <input type="number" class="form-control" name="price" value="<?= $product['price']?>">
     </div>

     <div class="form-group">
         <label for="count" style="font-weight: bold ;">Count :</label>
         <input type="text" class="form-control" name="count" value="<?= $product['count']?>">
     </div>

     <div class="form-group">
         <label for="description" style="font-weight: bold ;">Description :</label>
         <textarea class="form-control" name="descr" style="height:150px;" > value="<?= $product['descr']?>"</textarea>
     </div>

     <div class="form-group">
         <label for="image" style="font-weight: bold ;">Image :</label>
         <input type="file" class="form-control" name="image">
         <img src="img/<?=$product['img']?>" style="width:150px;height:150px">
         <br>
     </div>

     <div class="form-group">
         <label for="brandegory" style="font-weight: bold ;">Category :</label>
         <select name="category" class="form-control">
<?php

$select_cat = "SELECT * FROM category ";
$result_cat = $conn -> query($select_cat);
while( $cat = $result_cat ->fetch_assoc()){
    ?>
    
        <option value="<?= $cat['id'] ?>" <?php
        
        if ($cat['id'] ===$product['cat']) {
           echo "selected";
        }
        
        
        ?>><?=$cat['name']?></option>
<?php        
}
       
?>

         </select>
     </div>

     <div class="form-group">
         <label for="brand" style="font-weight: bold ;">Brand :</label>
         <select name="brand" class="form-control">
<?php

$select_brand = "SELECT * FROM brand";
$result_brand = $conn -> query($select_brand);
while( $brand = $result_brand ->fetch_assoc()){
    ?>
    
        <option value="<?= $brand['id'] ?>" <?php
        
        if ($brand['id'] ===$product['brand']) {
           echo "selected";
        }
        
        
        ?>><?=$brand['name']?></option>
<?php        
}
       
?>            
         </select>
     </div>

     <input type="submit" value="Update product" class="form-control btn btn-success">
</form>     