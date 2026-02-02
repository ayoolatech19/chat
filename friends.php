<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "chatting");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$user_id = $_SESSION['user_id'];
echo "$user_id";

$sql = "SELECT chats.id, chats.full_name
FROM record
JOIN chats 
  ON chats.id = 
     IF(record.sender_id = '$user_id', record.receiver_id, record.sender_id)
WHERE record.status = 'approved'
AND (record.sender_id = '$user_id' OR record.receiver_id = '$user_id')";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>ChatApp | My Friends</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .friends-wrapper {
            margin-left: 220px;
            padding: 20px;
        }

        .friends-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .friend-card {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .friend-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #4e54c8;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .friend-name {
            font-weight: bold;
        }

        .friend-actions a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            color: #fff;
            background: #4e54c8;
        }

        .friend-actions a:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

<!-- MAIN SIDEBAR -->
<div class="sidebar">
    <h2>ChatApp</h2>
    <a href="dashboard.php">Find Friends</a>
    <a href="friends.php" class="active">My Friends</a>
    <a href="requests.php">Requests</a>
    <a href="chat.php">Chats</a>
    <a href="index.php">Logout</a>
</div>

<!-- FRIENDS CONTENT -->
<div class="friends-wrapper">
    <h2>My Friends</h2>

    <div class="friends-grid">

        <!-- FRIEND CARD -->
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="friend-card">  
            <div class="friend-info">
                <div class="avatar">JD</div>
                <div>
                    <div class="friend-name"><?php echo $row['full_name']; ?></div>
                    <small>Online</small>
                </div>
            </div>
            <div class="friend-actions">
                <a href="chat.html">Chat</a>
            </div>
        </div>
<?php } ?>
    </div>
</div>

</body>
</html>
