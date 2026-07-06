<?php
session_start();
require 'config.php';

$error = '';

if(isset($_POST['login'])){

$email = trim($_POST['email']);
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);

if($stmt->rowCount()==1){

$user=$stmt->fetch(PDO::FETCH_ASSOC);

if(password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];
$_SESSION['user_name']=$user['full_name'];
$_SESSION['role']=$user['role'];

header("Location: dashboard.php");
exit;

}else{

$error="Invalid Password";

}

}else{

$error="Invalid Email";

}

}
?>

<!doctype html>
<html>
<head>

<meta charset="utf-8">

<title>MESIGO Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#f3f5f9;

}

.login-box{

max-width:420px;

margin:100px auto;

background:#fff;

padding:35px;

border-radius:15px;

box-shadow:0 0 20px rgba(0,0,0,.1);

}

</style>

</head>

<body>

<div class="login-box">

<h2 class="text-center mb-4">

MESIGO ERP

</h2>

<?php

if($error!=""){

echo "<div class='alert alert-danger'>$error</div>";

}

?>

<form method="post">

<div class="mb-3">

<label>Email</label>

<input

type="email"

name="email"

class="form-control"

required>

</div>

<div class="mb-3">

<label>Password</label>

<input

type="password"

name="password"

class="form-control"

required>

</div>

<button

class="btn btn-primary w-100"

name="login">

Login

</button>

</form>

</div>

</body>

</html>