<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "chatting");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$user_id = $_SESSION['user_id'];
echo "$user_id";

$sql =
 "SELECT 
    record.id AS request_id,
    record.sender_id,
    chats.full_name
FROM record
JOIN chats ON chats.id = record.sender_id
WHERE record.receiver_id = '$user_id'
AND record.status = 'pending'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>ChatApp | Friend Requests</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="sidebar">
    <h2>ChatApp</h2>
    <a href="dashboard.php">Add Friends</a>
    <a href="friends.php">My Friends</a>
    <a href="requests.php" class="active">Requests</a>
    <a href="chat.php">Chats</a>
    <a href="index.php">Logout</a>
</div>

    <div class="content">
        <h3>Friend Requests</h3>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="user-card">
        <span><?php echo $row['full_name']; ?></span>
        <div>
            <form action="" method="post">
                <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
            <button class="accept" name="accept">Accept</button>
            <button class="reject" name="reject">Reject</button>
            </form>
        </div>
    </div>
<?php } ?>

    </div>
</body>
</html>
<?php
if (isset($_POST['accept'])) {
    $request_id = $_POST['request_id'];

    $sql = "
        UPDATE record 
        SET status = 'approved' 
        WHERE id = '$request_id'
    ";

    mysqli_query($conn, $sql);
}

if (isset($_POST['reject'])) {
    $request_id = $_POST['request_id'];

    $sql = "
        UPDATE record 
        SET status = 'declined' 
        WHERE id = '$request_id'
    ";

    mysqli_query($conn, $sql);
}
?>

