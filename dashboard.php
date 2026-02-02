<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "chatting");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];
// echo "$user_id";
$user_name =   $_SESSION['user_name'];
echo "$user_name";

// Fetch users except logged-in user
$sql = "SELECT * FROM chats WHERE id != '$user_id'";
$result = mysqli_query($conn, $sql);

// Handle Add Friend
if (isset($_POST['add'])) {
    $sender_id   = $_POST['sender'];
    $receiver_id = $_POST['receiver'];

    // Check if request already exists (both directions)
    $check = "SELECT * FROM record 
              WHERE (sender_id='$sender_id' AND receiver_id='$receiver_id')
              OR (sender_id='$receiver_id' AND receiver_id='$sender_id')";
    $check_run = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_run) == 0) {
        $insert = "INSERT INTO record (sender_id, receiver_id, status)
                   VALUES ('$sender_id', '$receiver_id', 'pending')";
        mysqli_query($conn, $insert);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ChatApp | Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>ChatApp</h2>
    <a href="dashboard.php" class="active">Add Friends</a>
    <a href="friends.php">My Friends</a>
    <a href="requests.php">Requests</a>
    <a href="chat.php">Chats</a>
    <a href="index.php">Logout</a>
</div>

<div class="content">
    <h3>People You May Know</h3>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <div class="user-card">
        <span><?php echo $row['full_name']; ?></span>

        <?php
        $other_id = $row['id'];

        // Check relationship status
        $status_sql = "SELECT status FROM record 
                       WHERE (sender_id='$user_id' AND receiver_id='$other_id')
                       OR (sender_id='$other_id' AND receiver_id='$user_id')";
        $status_run = mysqli_query($conn, $status_sql);
        $status = mysqli_fetch_assoc($status_run)['status'] ?? '';
        ?>

        <form method="post">
            <input type="hidden" name="sender" value="<?php echo $user_id; ?>">
            <input type="hidden" name="receiver" value="<?php echo $other_id; ?>">

            <?php if ($status == 'pending') { ?>
                <button disabled>Pending...</button>

            <?php } elseif ($status == 'approved') { ?>
                <button disabled>Friends</button>

      <?php } elseif ($status == 'declined') { ?>
                <button disabled>Declined</button>

            <?php } else { ?>
                <button type="submit" name="add">Add Friend</button>
            <?php } ?>
        </form>
    </div>

<?php } ?>

</div>
</body>
</html>
