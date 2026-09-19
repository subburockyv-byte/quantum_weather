<?php
include "db.php";

$donor_id = 1;

$query = "
SELECT campaigns.title, donations.amount, donations.donation_date
FROM donations
JOIN campaigns ON donations.campaign_id = campaigns.id
WHERE donor_id='$donor_id'
";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Donation History</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:linear-gradient(135deg,#667eea,#764ba2);
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

/* MAIN CARD */

.container{
background:white;
width:700px;
padding:30px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
animation:fade 0.8s ease;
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

h2{
text-align:center;
margin-bottom:20px;
color:#333;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

th{
background:#2575fc;
color:white;
padding:12px;
text-align:center;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f5f5f5;
}

/* BACK BUTTON */

.back-container{
text-align:center;
margin-top:20px;
}

.back-btn{
display:inline-block;
padding:10px 25px;
background:#2575fc;
color:white;
text-decoration:none;
border-radius:25px;
font-weight:bold;
transition:0.3s;
}

.back-btn:hover{
background:#1a5ed9;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="container">

<h2>💰 Donation History</h2>

<table>

<tr>
<th>Campaign</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['title']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td><?php echo $row['donation_date']; ?></td>
</tr>

<?php } ?>

</table>

<div class="back-container">
<a href="donor_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</div>

</body>
</html>