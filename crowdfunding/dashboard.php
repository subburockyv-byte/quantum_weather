<?php
session_start();

// 1. Connection & Auth
if(!isset($_SESSION["user_id"]) || $_SESSION["role"]!="user"){
    header("Location: login.php");
    exit(); 
}

$conn = new mysqli("localhost","root","","crowdfunding");
if($conn->connect_error){ die("Database connection failed"); }

$creatorId = $_SESSION["user_id"];

// 2. Fetch User Details
$user_query = $conn->query("SELECT * FROM users WHERE id='$creatorId'");
$user_data = $user_query->fetch_assoc();
$username = $user_data['user_name'] ?? $user_data['username'] ?? $user_data['name'] ?? "User";

$msg = ""; 

// 3. Delete Logic: Campaign
if(isset($_GET['delete_id'])){
    $del_id = (int)$_GET['delete_id'];
    // Verification: Ensure the user owns the campaign before deleting
    $conn->query("DELETE FROM campaigns WHERE id=$del_id AND creatorId='$creatorId'");
    header("Location: dashboard.php?msg=Campaign Deleted");
    exit();
}

// 4. Delete Logic: Message
if(isset($_GET['delete_msg'])){
    $m_id = (int)$_GET['delete_msg'];
    $conn->query("DELETE m FROM messages m JOIN campaigns c ON m.campaign_id = c.id WHERE m.id=$m_id AND c.creatorId='$creatorId'");
    header("Location: dashboard.php");
    exit();
}

// 5. Create Campaign Logic
if(isset($_POST['create'])){
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $goal = (int)$_POST['goal'];
    $category = $conn->real_escape_string($_POST['category']);

    $targetFile = "default.jpg";
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $fileName = time().'_'.basename($_FILES['image']['name']);
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir,0777,true);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
    }

    $sql = "INSERT INTO campaigns (title, description, goal_amount, image, creatorId, raised_amount, category)
            VALUES ('$title', '$description', '$goal', '$targetFile', '$creatorId', 0, '$category')";
    
    if($conn->query($sql)) {
        $msg = "Success! Your campaign is now live.";
    } else {
        $msg = "Error: " . $conn->error;
    }
}

// Analytics Logic
$cat_stats = $conn->query("SELECT category, COUNT(*) as count FROM campaigns WHERE creatorId='$creatorId' GROUP BY category");
$counts = ['Health' => 0, 'Education' => 0, 'Emergency' => 0];
$total_c = 0;
while($r = $cat_stats->fetch_assoc()){
    if(isset($counts[$r['category']])) {
        $counts[$r['category']] = $r['count'];
        $total_c += $r['count'];
    }
}
$p1 = ($total_c > 0) ? ($counts['Health'] / $total_c) * 100 : 0;
$p2 = ($total_c > 0) ? ($counts['Education'] / $total_c) * 100 : 0;
$stop1 = $p1; $stop2 = $p1 + $p2;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FundHope | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #4e73df; --secondary: #1cc88a; --danger: #e74a3b; --warning: #f6c23e; --bg: #f8f9fc; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; color: #5a5c69; }
        nav { background: #fff; padding: 12px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }
        .nav-brand { font-weight: 700; color: var(--primary); text-decoration: none; font-size: 20px; }
        .nav-brand span { color: var(--secondary); }
        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: #5a5c69; font-size: 14px; font-weight: 600; }
        .profile-tag { background: #eaecf4; padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: 700; color: #333; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .analytics-row { display: grid; grid-template-columns: 1fr 1fr 1.5fr; gap: 20px; margin-bottom: 30px; }
        .card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .pie-chart { width: 90px; height: 90px; border-radius: 50%; background: conic-gradient(var(--primary) 0% <?php echo $stop1; ?>%, var(--secondary) <?php echo $stop1; ?>% <?php echo $stop2; ?>%, var(--warning) <?php echo $stop2; ?>% 100%); }
        .main-grid { display: grid; grid-template-columns: 1.4fr 1.1fr; gap: 25px; margin-bottom: 30px; }
        input, select, textarea { width: 100%; padding: 12px; margin: 8px 0 15px; border: 1px solid #d1d3e2; border-radius: 8px; box-sizing: border-box; }
        .btn-main { background: var(--primary); color: #fff; border: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: 700; cursor: pointer; }
        
        /* Campaign Item Styles */
        .camp-item { background: #fff; padding: 15px; border-radius: 12px; margin-bottom: 15px; border: 1px solid #e3e6f0; }
        .camp-actions { display: flex; gap: 10px; margin-top: 15px; border-top: 1px solid #f2f2f2; padding-top: 10px; }
        .action-link { text-decoration: none; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 6px; transition: 0.2s; }
        .edit-link { color: var(--primary); border: 1px solid var(--primary); }
        .edit-link:hover { background: var(--primary); color: #fff; }
        .delete-link { color: var(--danger); border: 1px solid var(--danger); }
        .delete-link:hover { background: var(--danger); color: #fff; }

        .inbox-section { margin-top: 40px; border-top: 3px solid var(--primary); padding-top: 20px; }
        .inbox-item { background: white; padding: 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="nav-brand">Raise<span>Up</span></a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="dashboard.php" style="color:var(--primary)">Dashboard</a>
        <div class="profile-tag">👤 <?php echo htmlspecialchars($username); ?></div>
    </div>
</nav>

<div class="container">
    <div class="analytics-row">
        <div class="card" style="border-left: 4px solid var(--primary);">
            <small>FUNDS RAISED</small>
            <?php $tr = $conn->query("SELECT SUM(raised_amount) as s FROM campaigns WHERE creatorId='$creatorId'")->fetch_assoc(); ?>
            <h2 style="margin:5px 0">₹<?php echo number_format($tr['s'] ?? 0); ?></h2>
        </div>
        <div class="card" style="border-left: 4px solid var(--secondary);">
            <small>CAMPAIGNS</small>
            <h2 style="margin:5px 0"><?php echo $total_c; ?></h2>
        </div>
        <div class="card" style="border-left: 4px solid var(--warning);">
            <small>IMPACT</small>
            <div style="display:flex; align-items:center; gap:20px;">
                <div class="pie-chart"></div>
                <div style="font-size:11px;">
                    <div><span style="color:var(--primary)">●</span> Health</div>
                    <div><span style="color:var(--secondary)">●</span> Edu</div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-grid">
        <div class="left card">
            <h3 style="margin-top:0">Launch Fundraiser</h3>
            <form method="POST" enctype="multipart/form-data">
                <input name="title" placeholder="Campaign Title" required>
                <select name="category"><option>Health</option><option>Education</option><option>Emergency</option></select>
                <textarea name="description" placeholder="Short description..." rows="2"></textarea>
                <input type="number" name="goal" placeholder="Goal (₹)" required>
                <input type="file" name="image">
                <button name="create" class="btn-main">Submit Campaign</button>
            </form>
        </div>

        <div class="right">
            <h3 style="margin-top:0">My Campaigns</h3>
            <?php
            $res = $conn->query("SELECT * FROM campaigns WHERE creatorId='$creatorId' ORDER BY id DESC");
            while($row = $res->fetch_assoc()):
                $prog = ($row['goal_amount'] > 0) ? ($row['raised_amount'] / $row['goal_amount']) * 100 : 0;
            ?>
            <div class="camp-item">
                <div style="display:flex; gap:10px;">
                    <img src="<?php echo $row['image']; ?>" style="width:50px; height:50px; border-radius:6px; object-fit:cover;">
                    <div style="flex:1">
                        <p style="font-weight:700; margin:0; font-size:14px; color:#333;"><?php echo htmlspecialchars($row['title']); ?></p>
                        <div style="background:#eaecf4; height:6px; margin:8px 0; border-radius:3px;">
                            <div style="background:var(--secondary); width:<?php echo min($prog, 100); ?>%; height:100%; border-radius:3px;"></div>
                        </div>
                        <small>₹<?php echo number_format($row['raised_amount']); ?> raised of ₹<?php echo number_format($row['goal_amount']); ?></small>
                    </div>
                </div>
                
                <div class="camp-actions">
                    <a href="edit_campaign.php?id=<?php echo $row['id']; ?>" class="action-link edit-link">Edit</a>
                    <a href="dashboard.php?delete_id=<?php echo $row['id']; ?>" 
                       class="action-link delete-link" 
                       onclick="return confirm('Delete this campaign forever?')">Delete</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="card inbox-section">
        <h3>📩 Donor Messages (Inbox)</h3>
        <hr style="border:0; border-top:1px solid #eee; margin-bottom:20px;">
        <?php
        $sql_inbox = "SELECT m.*, c.title 
                      FROM messages m 
                      INNER JOIN campaigns c ON m.campaign_id = c.id 
                      WHERE c.creatorId = '$creatorId' 
                      ORDER BY m.id DESC";
        $msgs = $conn->query($sql_inbox);
        
        if($msgs && $msgs->num_rows > 0):
            while($m = $msgs->fetch_assoc()): ?>
            <div class="inbox-item">
                <div class="inbox-text">
                    <b><?php echo htmlspecialchars($m['sender_name']); ?></b> <small style="color:#999;">on <?php echo htmlspecialchars($m['title']); ?></small>
                    <p style="margin:5px 0; color:#333; font-size:14px;">"<?php echo htmlspecialchars($m['message_body']); ?>"</p>
                </div>
                <a href="dashboard.php?delete_msg=<?php echo $m['id']; ?>" onclick="return confirm('Delete this message?')" style="color:var(--danger); font-size:12px; text-decoration:none; font-weight:bold;">Remove</a>
            </div>
        <?php endwhile; else: ?>
            <p style="text-align:center; color:#999; padding:20px;">No messages yet.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>