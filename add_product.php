<?php

session_start();

include __DIR__ . "/../includes/db.php";


if(isset($_POST['add'])){


$name=$_POST['name'];

$description=$_POST['description'];

$price=$_POST['price'];

$quantity=$_POST['quantity'];

$category=$_POST['category'];

$image=$_FILES['image']['name'];



move_uploaded_file(
$_FILES['image']['tmp_name'],
"../images/".$image
);



$sql="

INSERT INTO products

(category_id,product_name,description,price,quantity,image)

VALUES

('$category','$name','$description','$price','$quantity','$image')

";



$conn->query($sql);


header("Location: products.php");


}


?>



<div class="container mt-5">


<h2>
Add Product
</h2>



<form method="POST" enctype="multipart/form-data">


<input 
name="name"
class="form-control mb-3"
placeholder="Product Name"
required>



<textarea
name="description"
class="form-control mb-3"
placeholder="Description"></textarea>



<input
name="price"
class="form-control mb-3"
placeholder="Price"
required>



<input
name="quantity"
class="form-control mb-3"
placeholder="Quantity"
required>



<select name="category" class="form-control mb-3">


<?php

$result=$conn->query(
"SELECT * FROM categories"
);


while($cat=$result->fetch_assoc()){


?>


<option value="<?php echo $cat['id']; ?>">

<?php echo $cat['category_name']; ?>

</option>


<?php } ?>


</select>



<input 
type="file"
name="image"
class="form-control mb-3"
required>



<button 
name="add"
class="btn btn-success">

Add Product

</button>


</form>


</div>