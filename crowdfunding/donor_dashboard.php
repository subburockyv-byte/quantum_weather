<?php
include "db.php";

$search = "";
$msg_status = "";

// Handle Search Query
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM campaigns WHERE title LIKE '%$search%' OR category LIKE '%$search%'";
} else {
    $query = "SELECT * FROM campaigns ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);

// REAL LOGIC: Save message to database
if(isset($_POST['send_message'])){
    $sender = mysqli_real_escape_string($conn, $_POST['sender_name']);
    $body = mysqli_real_escape_string($conn, $_POST['msg_body']);
    $camp_id = (int)$_POST['camp_target'];

    if($camp_id > 0 && !empty($sender) && !empty($body)) {
        $sql = "INSERT INTO messages (sender_name, message_body, campaign_id) VALUES ('$sender', '$body', '$camp_id')";
        if(mysqli_query($conn, $sql)) {
            $msg_status = "Message sent to organizer!";
        } else {
            $msg_status = "Error: " . mysqli_error($conn);
        }
    } else {
        $msg_status = "Please fill all fields and select a campaign.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard | FundHope</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f4f7f6; min-height: 100vh; color: #333; }
        
        /* Navigation / Header Styling */
        .header { 
            background: white; 
            padding: 15px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.05); 
            margin-bottom: 20px; 
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .nav-left { display: flex; align-items: center; gap: 30px; }
        .logo { font-size: 24px; font-weight: 600; color: #2ecc71; text-decoration: none; }
        .nav-links a { 
            text-decoration: none; 
            color: #555; 
            font-weight: 400; 
            font-size: 15px;
            transition: 0.3s;
        }
        .nav-links a:hover { color: #2ecc71; }
        
        .search-form { display: flex; gap: 10px; }
        .search-box { padding: 10px 18px; border-radius: 25px; border: 1px solid #ddd; outline: none; width: 250px; }
        .search-btn { padding: 10px 22px; border: none; background: #58d68d; color: white; border-radius: 25px; cursor: pointer; font-weight: 600; }
        
        /* Layout Styling */
        .main-layout { max-width: 1300px; margin: 0 auto; display: grid; grid-template-columns: 1fr 350px; gap: 30px; padding: 20px; }
        .container { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #eee; display: flex; flex-direction: column; }
        .progress { background: #eee; height: 10px; border-radius: 20px; overflow: hidden; margin-top: 15px; }
        .progress-bar { height: 100%; background: #58d68d; }
        .percent { margin-top: 8px; font-size: 13px; font-weight: 600; color: #2ecc71; }
        .msg-card { background: white; padding: 30px; border-radius: 16px; border: 1px solid #eee; box-shadow: 0 4px 12px rgba(0,0,0,0.05); position: sticky; top: 100px; }
        .msg-input, .msg-textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; }
        .send-btn { width: 100%; padding: 12px; background: #58d68d; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .view-btn { display: block; text-align: center; padding: 12px; background: #ecf0f1; color: #2c3e50; text-decoration: none; border-radius: 25px; font-weight: 600; margin-top: auto; }
        .update-section { margin-top: 15px; padding: 12px; background: #f0fff4; border-left: 3px solid #2ecc71; border-radius: 8px; font-size: 12px; }
        
        @media(max-width: 900px) { .main-layout { grid-template-columns: 1fr; } .header { padding: 15px 20px; flex-direction: column; gap: 15px; } }
    </style>
</head>
<body>

<div class="header">
    <div class="nav-left">
        <a href="index.php" class="logo">RaiseUp</a>
        <nav class="nav-links">
            <a href="index.php">Home</a>
        </nav>
    </div>
    
    <form method="GET" class="search-form">
        <input type="text" name="search" class="search-box" placeholder="Search causes..." value="<?php echo htmlspecialchars($search); ?>">
        <button class="search-btn">Search</button>
    </form>
</div>

<div class="main-layout">
    <div class="container">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $percent = ($row['goal_amount'] > 0) ? ($row['raised_amount'] / $row['goal_amount']) * 100 : 0;
        ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?></p>
                <div style="font-size: 13px; margin-top: 10px;">
                    <p><b>Goal:</b> ₹<?php echo number_format($row['goal_amount']); ?></p>
                    <p><b>Raised:</b> ₹<?php echo number_format($row['raised_amount']); ?></p>
                </div>
                <div class="progress"><div class="progress-bar" style="width: <?php echo min($percent, 100); ?>%"></div></div>
                <div class="percent"><?php echo round($percent); ?>% funded</div>
                
                <?php if (!empty($row['owner_message'])): ?>
                <div class="update-section">
                    <b>Organizer Update:</b><br>
                    <i>"<?php echo htmlspecialchars($row['owner_message']); ?>"</i>
                </div>
                <?php endif; ?>
                
                <div style="margin-top: 20px;">
                    <a href="campaign_details.php?id=<?php echo $row['id']; ?>" class="view-btn">View Details</a>
                </div>
            </div>
        <?php } } else { echo "<p>No campaigns found.</p>"; } ?>
    </div>

    <div class="msg-side">
        <div class="msg-card">
            <h4>Contact Organizer</h4>
            <p style="font-size: 12px; color: #777; margin-bottom: 15px;">Have questions? Send a message directly.</p>
            <form method="POST">
                <input type="text" name="sender_name" class="msg-input" placeholder="Your Name" required>
                <select name="camp_target" class="msg-input" required>
                    <option value="">Select Campaign</option>
                    <?php 
                    mysqli_data_seek($result, 0); 
                    while($c = mysqli_fetch_assoc($result)) {
                        echo "<option value='".$c['id']."'>".$c['title']."</option>";
                    }
                    ?>
                </select>
                <textarea name="msg_body" class="msg-textarea" placeholder="Write your message here..." rows="4" required></textarea>
                <button name="send_message" class="send-btn">Send Message</button>
            </form>
            <?php if($msg_status) echo "<p style='color:green; font-size:12px; margin-top:10px; text-align:center;'>$msg_status</p>"; ?>
        </div>
    </div>
</div>

</body>
</html>