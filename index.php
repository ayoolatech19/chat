<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "chatting";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ChatApp | Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">
    <div class="auth-box">
        <h2>Welcome Back</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <button name="login">Login</button>
            <p>No account? <a href="signup.html">Sign up</a></p>
        </form>
    </div>
</body>
</html>
<?php
if (isset($_POST['login'])) {

    $email=  $_POST['email'];
    $password = $_POST['password'];

    // Match phone AND password
    $sql = "SELECT * FROM chats 
            WHERE emails= '$email' AND passwords = '$password' 
            ";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // // Save session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name']  = $user['full_name'];
        // $_SESSION['user_phone'] = $user['phone'];
        // $_SESSION['user_role']  = $user['roles'];

        // Redirect
   echo 'Login successful. <a href="dashboard.php">Go to Dashboard</a>';
    } else {
        echo "No record found";
    }
}


?>
