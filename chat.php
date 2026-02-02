
<?php
session_start();

// $chat_id = isset($_GET['chat_id']) ? $_GET['chat_id'] : null;
// $chat_name = isset($_GET['chat_name']) ? $_GET['chat_name'] : 'Select a chat';


$conn = mysqli_connect("localhost", "root", "", "chatting");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$user_id = $_SESSION['user_id'];
echo "$user_id";

// $chat_id = $_GET['chat_id'];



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
    <title>ChatApp | Chat</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="chat-body">
   <div class="chat-sidebar">
    <h3>Chats</h3>

    <table class="chat-table">
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td class="chat-user">
                        <a href="messages.php?chat_id=<?php echo $row['id'];?>">
<?php echo htmlspecialchars($row['full_name']); ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
      <!-- <div class="messages">
            <div class="msg received">Hello 👋</div>
            <div class="msg sent">Hi, how are you?</div>
        </div>
        <div class="chat-input">
            <input type="text" placeholder="Type a message...">
            <button>Send</button>
        </div> -->



        <!-- 