<?php
session_start();

if(!isset($_SESSION["user_id"]) || $_SESSION["role"]!="admin"){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","crowdfunding");
if($conn->connect_error){
    die("Database connection failed");
}

/* DELETE CAMPAIGN */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM campaigns WHERE id=$id");
    header("Location: admin.php");
    exit();
}

/* APPROVE CAMPAIGN */
if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE campaigns SET status='approved' WHERE id=$id");
    header("Location: admin.php");
    exit();
}

/* DASHBOARD STATS */
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalRequests = $conn->query("SELECT COUNT(*) as total FROM campaigns")->fetch_assoc()['total'];
$pending = $conn->query("SELECT COUNT(*) as total FROM campaigns WHERE status='pending'")->fetch_assoc()['total'];
$verified = $conn->query("SELECT COUNT(*) as total FROM campaigns WHERE status='approved'")->fetch_assoc()['total'];
$rejected = $conn->query("SELECT COUNT(*) as total FROM campaigns WHERE status='rejected'")->fetch_assoc()['total'];
$activeCampaigns = $conn->query("SELECT COUNT(*) as total FROM campaigns WHERE status='approved'")->fetch_assoc()['total'];
$totalDonations = $conn->query("SELECT COUNT(*) as total FROM donations")->fetch_assoc()['total'];
$totalFunds = $conn->query("SELECT SUM(amount) as total FROM donations")->fetch_assoc()['total'];

/* Fetch Users */
$users = $conn->query("SELECT id, name, email" . 
    (mysqli_query($conn,"SHOW COLUMNS FROM users LIKE 'created_at'")->num_rows ? ", created_at" : "") . 
    " FROM users ORDER BY id DESC");

/* Fetch Donors (users who donated) */
$donors = $conn->query("
    SELECT u.id, u.name, u.email, COALESCE(SUM(d.amount),0) as total_donated" . 
    (mysqli_query($conn,"SHOW COLUMNS FROM users LIKE 'created_at'")->num_rows ? ", u.created_at" : "") . "
    FROM users u
    LEFT JOIN donations d ON u.id = d.donor_id
    GROUP BY u.id
    ORDER BY total_donated DESC
");

/* Fetch Campaigns */
$campaigns = $conn->query("SELECT * FROM campaigns ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    color: #333;
    background: linear-gradient(135deg, #1e3c72, #2a5298, #c1f0f6, #7ed957, #ffffff);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Navbar */
nav {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    position: sticky;
    top: 0;
    z-index: 100;
}
nav h1 { margin: 0; font-size: 24px; color: #1e3c72; }
nav .nav-buttons button {
    background: #1e3c72;
    color: #fff;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    margin-left: 10px;
    font-weight: bold;
    transition: all 0.3s ease;
}
nav .nav-buttons button:hover {
    background: #7ed957;
    color: #fff;
    transform: translateY(-2px);
}

/* Container */
.container { width: 95%; margin: auto; margin-top: 30px; }

/* Stats Cards */
.stats {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
}

/* Base card style */
.card {
    flex: 1 1 200px;
    background: #fff; /* solid white */
    border-radius: 13px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    color: #333;
    font-weight: bold;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
}

/* Colored side stripe */
.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 8px; /* thickness of the stripe */
    height: 100%;
    border-radius: 10px 0 0 10px;
}

/* Assign different colors to cards using nth-child */
.stats .card:nth-child(1)::before { background: #e74c3c; }  /* red */
.stats .card:nth-child(2)::before { background: #3498db; }  /* blue */
.stats .card:nth-child(3)::before { background: #2ecc71; }  /* green */
.stats .card:nth-child(4)::before { background: #9b59b6; }  /* violet */
.stats .card:nth-child(5)::before { background: #f39c12; }  /* orange */
.stats .card:nth-child(6)::before { background: #1abc9c; }  /* teal */
.stats .card:nth-child(7)::before { background: #e67e22; }  /* deep orange */
.stats .card:nth-child(8)::before { background: #2980b9; }  /* darker blue */

/* Card hover */
.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

.card h3 { margin-top: 10px; }
.number { font-size: 28px; font-weight: bold; }

/* Tables */
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    color: #333;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    display: none;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}
th {
    background: #3498db;
    color: #fff;
}

/* Buttons in tables */
button.approve {
    background: #2a5298;
    color: #fff;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s ease;
}
button.approve:hover { background: #7ed957; transform: translateY(-2px); }

button.delete {
    background: #c0392b;
    color: #fff;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s ease;
}
button.delete:hover { background: #e74c3c; transform: translateY(-2px); }

button[disabled] {
    background: gray;
    color: white;
    cursor: not-allowed;
}
</style>
<script>
function showSection(sectionId){
    const sections = ['usersTable','donorsTable','campaignTable'];
    sections.forEach(id => {
        document.getElementById(id).style.display = (id === sectionId) ? 'table' : 'none';
    });
}
</script>
</head>
<body>

<nav>
    <h1>Admin Dashboard</h1>
    <div class="nav-buttons">
        <button onclick="showSection('usersTable')">Users</button>
        <button onclick="showSection('donorsTable')">Donors</button>
        <button onclick="showSection('campaignTable')">Manage Campaigns</button>
        <a href="logout.php"><button>Logout</button></a>
    </div>
</nav>

<div class="container">

<!-- Stats Section -->
<div class="stats">
    <div class="card"><div class="number"><?php echo $totalUsers; ?></div><h3>Total Users</h3></div>
    <div class="card"><div class="number"><?php echo $totalRequests; ?></div><h3>Total Requests</h3></div>
    <div class="card"><div class="number"><?php echo $pending; ?></div><h3>Pending Verifications</h3></div>
    <div class="card"><div class="number"><?php echo $verified; ?></div><h3>Verified Cases</h3></div>
    <div class="card"><div class="number"><?php echo $rejected; ?></div><h3>Rejected Cases</h3></div>
    <div class="card"><div class="number"><?php echo $activeCampaigns; ?></div><h3>Active Campaigns</h3></div>
    <div class="card"><div class="number"><?php echo $totalDonations; ?></div><h3>Total Donations</h3></div>
    <div class="card"><div class="number">₹<?php echo $totalFunds; ?></div><h3>Total Funds Raised</h3></div>
</div>

<!-- Users Table -->
<table id="usersTable">
<tr>
<th>ID</th><th>Name</th><th>Email</th>
<?php if(mysqli_query($conn,"SHOW COLUMNS FROM users LIKE 'created_at'")->num_rows) echo "<th>Registered At</th>"; ?>
</tr>
<?php while($user = $users->fetch_assoc()){ ?>
<tr>
<td><?php echo $user['id']; ?></td>
<td><?php echo $user['name']; ?></td>
<td><?php echo $user['email']; ?></td>
<?php if(isset($user['created_at'])) echo "<td>".$user['created_at']."</td>"; ?>
</tr>
<?php } ?>
</table>

<!-- Donors Table -->
<table id="donorsTable">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Total Donated</th>
<?php if(mysqli_query($conn,"SHOW COLUMNS FROM users LIKE 'created_at'")->num_rows) echo "<th>Registered At</th>"; ?>
</tr>
<?php while($donor = $donors->fetch_assoc()){ ?>
<tr>
<td><?php echo $donor['id']; ?></td>
<td><?php echo $donor['name']; ?></td>
<td><?php echo $donor['email']; ?></td>
<td>₹<?php echo $donor['total_donated']; ?></td>
<?php if(isset($donor['created_at'])) echo "<td>".$donor['created_at']."</td>"; ?>
</tr>
<?php } ?>
</table>

<!-- Campaigns Table -->
<table id="campaignTable">
<tr><th>ID</th><th>Title</th><th>Goal</th><th>Raised</th><th>Status</th><th>Actions</th></tr>
<?php while($row = $campaigns->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td>₹<?php echo $row['goal_amount']; ?></td>
<td>₹<?php echo $row['raised_amount']; ?></td>
<td><?php echo ucfirst($row['status']); ?></td>
<td>
<?php if($row['status']=='pending'){ ?>
<a href="admin.php?approve=<?php echo $row['id']; ?>"><button class="approve">Approve</button></a>
<a href="admin.php?delete=<?php echo $row['id']; ?>"><button class="delete">Delete</button></a>
<?php } else { ?>
<button disabled>Approved</button>
<a href="admin.php?delete=<?php echo $row['id']; ?>"><button class="delete">Delete</button></a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>