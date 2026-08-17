<?php

session_start();

include __DIR__ . "/../includes/db.php";


// Check Admin Login

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){

    header("Location: login.php");

    exit();

}



include __DIR__ . "/../includes/header.php";

?>



<div class="container mt-5">


<h1 class="mb-4">

Admin Dashboard

</h1>



<div class="row">



<?php


// Count Products

$productCount = $conn->query(
"SELECT * FROM products"
)->num_rows;



// Count Customers

$customerCount = $conn->query(
"SELECT * FROM users WHERE role='customer'"
)->num_rows;



// Count Orders

$orderCount = $conn->query(
"SELECT * FROM orders"
)->num_rows;



?>



<div class="col-md-4 mb-4">


<div class="card bg-primary text-white p-4">


<h3>

Products

</h3>


<h1>

<?php echo $productCount; ?>

</h1>


<a href="products.php" class="text-white">

Manage Products

</a>


</div>


</div>





<div class="col-md-4 mb-4">


<div class="card bg-success text-white p-4">


<h3>

Customers

</h3>


<h1>

<?php echo $customerCount; ?>

</h1>


<a href="customers.php" class="text-white">

View Customers

</a>


</div>


</div>





<div class="col-md-4 mb-4">


<div class="card bg-danger text-white p-4">


<h3>

Orders

</h3>


<h1>

<?php echo $orderCount; ?>

</h1>


<a href="orders.php" class="text-white">

Manage Orders

</a>


</div>


</div>



</div>



</div>



<?php

include __DIR__ . "/../includes/footer.php";

?>