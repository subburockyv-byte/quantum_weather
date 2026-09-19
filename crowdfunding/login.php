<?php
session_start();
include 'db.php';

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email=$_POST["email"];
$password=$_POST["password"];

/* FETCH USER */

$sql="SELECT * FROM users WHERE email=?";
$stmt=$conn->prepare($sql);
$stmt->bind_param("s",$email);
$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows==1){

$user=$result->fetch_assoc();

/* VERIFY PASSWORD */

if(password_verify($password,$user["password"])){

$_SESSION["user_id"]=$user["id"];
$_SESSION["user_name"]=$user["name"];
$_SESSION["role"]=$user["role"];

/* ROLE REDIRECT */

if($user["role"]=="admin"){
header("Location: admin.php");
}
else{
header("Location: index.php");
}

exit();

}else{
$error="Invalid password";
}

}else{
$error="User not found";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body{
margin:0;
font-family:Segoe UI,sans-serif;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#667eea,#764ba2);
}

form{
background:white;
padding:35px;
width:320px;
border-radius:12px;
box-shadow:0 6px 18px rgba(0,0,0,.3);
text-align:center;
}

h2{
color:#4a6cf7;
}

input{
width:100%;
padding:12px;
margin-top:10px;
border-radius:6px;
border:1px solid #ccc;
box-sizing:border-box;
}

input:focus{
outline:none;
border:2px solid #4a6cf7;
}

button{
width:100%;
padding:12px;
margin-top:15px;
border:none;
border-radius:6px;
background:#4a6cf7;
color:white;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:scale(1.05);
box-shadow:0 4px 12px rgba(0,0,0,.2);
}

.signup-link{
margin-top:15px;
font-size:14px;
}

.signup-link a{
text-decoration:none;
font-weight:bold;
color:#4a6cf7;
}

.error{
color:red;
margin-top:10px;
font-weight:bold;
}

</style>
</head>

<body>

<form method="POST">

<h2>Login</h2>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

<div class="signup-link">
Don't have an account?
<a href="signup.php">Signup here</a>
</div>

<?php
if($error){
echo "<p class='error'>$error</p>";
}
?>

</form>

</body>
</html>