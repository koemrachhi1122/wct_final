<?php

session_start();

include __DIR__ . "/../includes/db.php";


if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){

    header("Location: login.php");
    exit();

}


// Update Status

if(isset($_POST['update_status'])){


$id=$_POST['order_id'];

$status=$_POST['status'];



$conn->query("

UPDATE orders

SET status='$status'

WHERE id='$id'

");


}



include __DIR__ . "/../includes/header.php";

?>


<div class="container mt-5">


<h2 class="mb-4">

Orders

</h2>




<table class="table table-bordered bg-white">


<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>



<?php


$sql="

SELECT orders.*, users.fullname

FROM orders

JOIN users

ON orders.user_id = users.id

ORDER BY orders.id DESC

";



$result=$conn->query($sql);



while($order=$result->fetch_assoc()){


?>


<tr>


<td>

#<?php echo $order['id']; ?>

</td>



<td>

<?php echo $order['fullname']; ?>

</td>



<td>

$<?php echo $order['total']; ?>

</td>



<td>


<form method="POST">


<input 
type="hidden"
name="order_id"
value="<?php echo $order['id']; ?>">



<select 
name="status"
class="form-control">


<option 
<?php if($order['status']=="Pending") echo "selected"; ?>>

Pending

</option>


<option
<?php if($order['status']=="Processing") echo "selected"; ?>>

Processing

</option>


<option
<?php if($order['status']=="Completed") echo "selected"; ?>>

Completed

</option>


<option
<?php if($order['status']=="Cancelled") echo "selected"; ?>>

Cancelled

</option>


</select>



</td>



<td>

<?php echo $order['order_date']; ?>

</td>



<td>


<button

name="update_status"

class="btn btn-primary btn-sm">

Update

</button>



</form>


</td>


</tr>


<?php } ?>


</table>


</div>



<?php

include __DIR__ . "/../includes/footer.php";

?>