<?php
session_start();
if(!isset($_SESSION["role"]) || $_SESSION["role"]!="user"){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Crowdfunding System</title>

<style>

body{
margin:0;
font-family:Arial;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#667eea,#764ba2);
}

/* main card */
.container{
background:white;
padding:50px;
border-radius:15px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
animation:fade 1s ease;
}

@keyframes fade{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

h1{
margin-bottom:30px;
color:#333;
}

/* buttons */
.btn{
display:inline-block;
margin:15px;
padding:15px 35px;
font-size:18px;
border:none;
border-radius:8px;
cursor:pointer;
color:white;
text-decoration:none;
transition:0.3s;
}

/* user button */
.user{
background:#28a745;
}

.user:hover{
background:#218838;
transform:scale(1.05);
}

/* donor button */
.donor{
background:#2575fc;
}

.donor:hover{
background:#1a5ed9;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="container">

<h1>Crowdfunding Platform</h1>

<p>Select your role</p>

<a href="dashboard.php" class="btn user">Create a Campagin</a>

<a href="donor_dashboard.php" class="btn donor">Want to donate</a>

</div>

</body>
</html>