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


<h2 class="mb-4">

Customers

</h2>



<table class="table table-bordered bg-white">


<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Register Date</th>

</tr>



<?php


$result = $conn->query(

"SELECT * FROM users WHERE role='customer'"

);



while($user=$result->fetch_assoc()){


?>


<tr>


<td>

<?php echo $user['id']; ?>

</td>



<td>

<?php echo $user['fullname']; ?>

</td>



<td>

<?php echo $user['email']; ?>

</td>



<td>

<?php echo $user['created_at']; ?>

</td>



</tr>


<?php } ?>


</table>


</div>



<?php

include __DIR__ . "/../includes/footer.php";

?>