<?php

session_start();

include __DIR__ . "/../includes/db.php";


if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){

    header("Location: login.php");
    exit();

}


include __DIR__ . "/../includes/header.php";

?>


<div class="container mt-5">


<div class="d-flex justify-content-between mb-4">


<h2>
Manage Products
</h2>


<a href="add_product.php" class="btn btn-success">

<i class="fa fa-plus"></i>
Add Product

</a>


</div>



<table class="table table-bordered bg-white">


<tr>

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Action</th>

</tr>



<?php


$result = $conn->query(
"SELECT * FROM products"
);



while($row=$result->fetch_assoc()){


?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>



<td>

<img 
src="../images/<?php echo $row['image']; ?>"
width="70">

</td>



<td>
<?php echo $row['product_name']; ?>
</td>



<td>
$<?php echo $row['price']; ?>
</td>



<td>
<?php echo $row['quantity']; ?>
</td>



<td>


<a href="edit_product.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>



<a href="delete_product.php?id=<?php echo $row['id']; ?>"
onclick="return confirmDelete();"
class="btn btn-danger btn-sm">

Delete

</a>


</td>



</tr>



<?php } ?>


</table>


</div>


<?php

include __DIR__ . "/../includes/footer.php";

?>