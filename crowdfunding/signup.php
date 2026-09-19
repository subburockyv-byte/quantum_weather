<?php
include 'db.php';

$success="";
$error="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);
$role = $_POST["role"];

/* CHECK IF EMAIL EXISTS */

$check = "SELECT id FROM users WHERE email=?";
$stmt = $conn->prepare($check);
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){

$error = "Email already registered. Please login.";

}else{

/* INSERT USER */

$sql="INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)";
$stmt=$conn->prepare($sql);
$stmt->bind_param("ssss",$name,$email,$password,$role);

if($stmt->execute()){

$success="Signup successful! You can login now.";

}else{

$error="Signup failed. Try again.";

}

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>

<style>

body{
margin:0;
font-family:Segoe UI,sans-serif;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(270deg,#0d6efd,#1e90ff,#28a745);
background-size:600% 600%;
animation:gradientBG 12s ease infinite;
}

@keyframes gradientBG{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

form{
background:white;
padding:35px;
width:340px;
border-radius:12px;
box-shadow:0 6px 18px rgba(0,0,0,.3);
text-align:center;
}

h2{
color:#0d6efd;
margin-bottom:10px;
}

input,select{
width:100%;
padding:12px;
margin-top:10px;
border-radius:6px;
border:1px solid #ccc;
box-sizing:border-box;
}

input:focus,select:focus{
outline:none;
border:2px solid #0d6efd;
}

button{
width:100%;
padding:12px;
margin-top:15px;
border:none;
border-radius:6px;
background:linear-gradient(135deg,#28a745,#0d6efd);
color:white;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:scale(1.05);
box-shadow:0 4px 12px rgba(0,123,255,.4);
}

.login-link{
margin-top:15px;
font-size:14px;
}

.login-link a{
text-decoration:none;
font-weight:bold;
color:#0d6efd;
}

.message{
margin-top:15px;
font-weight:bold;
}

.success{
color:green;
}

.error{
color:red;
}

</style>
</head>

<body>

<form method="POST">

<h2>Create Account</h2>

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<select name="role" required>
<option value="">Select Role</option>
<option value="user">User</option>
<option value="admin">Admin</option>
</select>

<button type="submit">Sign Up</button>

<div class="login-link">
Already have an account?
<a href="login.php">Login here</a>
</div>

<?php
if($success) echo "<p class='message success'>$success</p>";
if($error) echo "<p class='message error'>$error</p>";
?>

</form>

</body>
</html>