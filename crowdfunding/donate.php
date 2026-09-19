<?php
include "db.php";

$donor_id = 1;   // simulated donor

$campaign_id = $_POST['campaign_id'];
$amount = $_POST['amount'];

$insert = "INSERT INTO donations(donor_id,campaign_id,amount)
VALUES('$donor_id','$campaign_id','$amount')";

mysqli_query($conn,$insert);

$update = "UPDATE campaigns 
SET raised_amount = raised_amount + $amount 
WHERE id='$campaign_id'";

mysqli_query($conn,$update);
?>

<!DOCTYPE html>
<html>
<head>
<title>Donation Successful</title>

<style>

body{
font-family: Arial;
background: linear-gradient(135deg,#667eea,#764ba2);
margin:0;
padding:0;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* success card */
.card{
background:white;
padding:40px;
border-radius:15px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
animation:fade 0.8s ease;
}

@keyframes fade{
from{
opacity:0;
transform:translateY(30px);
}
to{
opacity:1;
transform:translateY(0);
}
}

.success-icon{
font-size:60px;
color:#28a745;
}

h2{
color:#333;
margin-top:10px;
}

/* button */
a{
display:inline-block;
margin-top:20px;
padding:12px 20px;
background:#2575fc;
color:white;
text-decoration:none;
border-radius:6px;
font-weight:bold;
transition:0.3s;
}

a:hover{
background:#1a5ed9;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="card">

<div class="success-icon">✔</div>

<h2>Donation Successful!</h2>

<p>Thank you for supporting this campaign.</p>

<a href="donor_dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>