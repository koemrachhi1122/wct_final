<?php

include __DIR__ . "/../includes/db.php";


$id=$_GET['id'];



$result=$conn->query(

"SELECT * FROM products WHERE id='$id'"

);


$product=$result->fetch_assoc();



if(isset($_POST['update'])){


$name=$_POST['name'];

$price=$_POST['price'];

$quantity=$_POST['quantity'];

$description=$_POST['description'];



$conn->query("

UPDATE products SET

product_name='$name',

description='$description',

price='$price',

quantity='$quantity'

WHERE id='$id'

");



header("Location: products.php");


}



?>



<div class="container mt-5">


<h2>
Edit Product
</h2>


<form method="POST">


<input

name="name"

class="form-control mb-3"

value="<?php echo $product['product_name']; ?>">



<textarea

name="description"

class="form-control mb-3">

<?php echo $product['description']; ?>

</textarea>



<input

name="price"

class="form-control mb-3"

value="<?php echo $product['price']; ?>">



<input

name="quantity"

class="form-control mb-3"

value="<?php echo $product['quantity']; ?>">



<button

name="update"

class="btn btn-warning">

Update

</button>


</form>


</div>