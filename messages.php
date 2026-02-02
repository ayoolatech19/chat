<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "chatting");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in");
}

$sender_id = $_SESSION['user_id'];
$receiver_id = isset($_GET['chat_id']) ? $_GET['chat_id'] : null;

if (!$receiver_id) {
    die("No chat selected");
}



if (isset($_POST['send'])) {
    $message = ($_POST['message']);


    if ($message !== "") {
        $sqli = "INSERT INTO messages (sender_id, receiver_id, messages)
                VALUES ('$sender_id', '$receiver_id', '$message')";
        mysqli_query($conn, $sqli);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chat</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f0f2f5;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.chat-container {
    width: 400px;
    height: 600px;
    background: #fff;
    display: flex;
    flex-direction: column;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.chat-messages {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #f9f9f9;
    display: flex;
    flex-direction: column;
}

.message {
    max-width: 70%;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 10px;
    font-size: 14px;
}

.sent {
    background: #4f46e5;
    color: #fff;
    align-self: flex-end;
}

.received {
    background: #e5e7eb;
    align-self: flex-start;
}

.chat-input {
    display: flex;
    padding: 10px;
    border-top: 1px solid #ddd;
}

.chat-input input {
    flex: 1;
    padding: 10px;
    border-radius: 20px;
    border: 1px solid #ccc;
    outline: none;
}

.chat-input button {
    margin-left: 10px;
    padding: 10px 15px;
    background: #4f46e5;
    color: #fff;
    border: none;
    border-radius: 20px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="chat-container">

    <div class="chat-messages">
        <?php

        $sql = "
            SELECT * FROM messages
            WHERE (sender_id = '$sender_id' AND receiver_id = '$receiver_id')
               OR (sender_id = '$receiver_id' AND receiver_id = '$sender_id')
        ";

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['sender_id'] == $sender_id) {
                echo '<div class="message sent">' . htmlspecialchars($row['messages']).'</div>';
            } else {
                echo '<div class="message received">' . htmlspecialchars($row['messages']).'</div>';
            }
        }
        ?>
    </div>

    <form class="chat-input" method="post">
        <input type="text" name="message" placeholder="Type a message..." autocomplete="off">
        <button name="send">Send</button>
    </form>
</div>
</body>
</html>
