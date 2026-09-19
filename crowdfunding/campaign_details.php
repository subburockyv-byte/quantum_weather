<?php
include "db.php";

$id = $_GET['id'];

$query = "SELECT * FROM campaigns WHERE id='$id'";
$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);

$goal = $row['goal_amount'];
$raised = $row['raised_amount'];

$percent = 0;
if($goal > 0){
$percent = ($raised/$goal)*100;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Campaign Details</title>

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

/* Main card */
.card{
background:white;
width:500px;
padding:30px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
animation:fade 1s;
}

@keyframes fade{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

h2{
margin-top:0;
color:#333;
}

p{
color:#555;
line-height:1.6;
}

/* progress bar */
.progress{
background:#eee;
height:12px;
border-radius:10px;
overflow:hidden;
margin:10px 0 20px;
}

.progress-bar{
height:12px;
background:linear-gradient(90deg,#00c6ff,#0072ff);
width:<?php echo $percent; ?>%;
transition:2px;
}

/* donate section */
h3{
margin-top:25px;
}

input[type="number"]{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
font-size:16px;
}

/* donate button */
button{
margin-top:15px;
width:100%;
padding:12px;
background:#2575fc;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#1a5ed9;
transform:scale(1.05);
}

/* back button */
.back{
display:inline-block;
margin-top:15px;
text-decoration:none;
color:#2575fc;
font-weight:bold;
}

.back:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="card">

<h2><?php echo $row['title']; ?></h2>

<p><?php echo $row['description']; ?></p>

<p><b>Goal Amount:</b> ₹<?php echo $goal; ?></p>

<p><b>Raised Amount:</b> ₹<?php echo $raised; ?></p>

<div class="progress">
<div class="progress-bar"></div>
</div>

<h3>Donate</h3>

<form action="donate.php" method="POST">

<input type="hidden" name="campaign_id" value="<?php echo $row['id']; ?>">

<input type="number" name="amount" placeholder="Enter donation amount" required>

<button type="submit">Donate Now</button>

</form>

<a class="back" href="donor_dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>