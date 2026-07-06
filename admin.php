<?php

require 'config.php';

$name="Abhishek Patel";
$email="admin@mesigo.com";
$mobile="9274797981";
$password="export123";

$hash=password_hash($password,PASSWORD_DEFAULT);

$stmt=$pdo->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);

if($stmt->rowCount()>0){

echo "<h2>User Already Exists</h2>";

}else{

$stmt=$pdo->prepare("INSERT INTO users(full_name,email,mobile,password,role,status)
VALUES(?,?,?,?,?,?)");

$stmt->execute([
$name,
$email,
$mobile,
$hash,
'admin',
1
]);

echo "<h2 style='color:green'>
Admin Created Successfully
</h2>";

echo "<hr>";

echo "Email : ".$email."<br>";

echo "Password : ".$password;

}
?>