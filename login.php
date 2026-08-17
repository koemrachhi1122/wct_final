<?php

session_start();

include __DIR__ . "/../includes/db.php";


if(isset($_POST['login'])){


$email=$_POST['email'];

$password=$_POST['password'];



$result=$conn->query(

"SELECT * FROM users WHERE email='$email' AND role='admin'"

);



if($result->num_rows > 0){


$user=$result->fetch_assoc();



if(password_verify($password,$user['password'])){


$_SESSION['user']=$user;


header("Location: dashboard.php");

exit();


}


}



$error="Invalid Admin Login";


}

?>


<!DOCTYPE html>

<html>

<head>

<title>Admin Login</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<div class="row justify-content-center">


<div class="col-md-4">


<div class="card p-4">


<h2 class="text-center">

Admin Login

</h2>



<?php

if(isset($error)){

echo "

<div class='alert alert-danger'>

$error

</div>

";

}

?>



<form method="POST">


<input

type="email"

name="email"

class="form-control mb-3"

placeholder="Email"

required>




<input

type="password"

name="password"

class="form-control mb-3"

placeholder="Password"

required>



<button

name="login"

class="btn btn-dark w-100">

Login

</button>


</form>


</div>


</div>


</div>


</div>


</body>

</html>