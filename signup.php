
<!DOCTYPE html>
<html>
<head>
    <title>ChatApp | Sign Up</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">
    <div class="auth-box">
        <h2>Create Account</h2>
        <form method="POST">
            <input type="text" name="fullname"  placeholder="Full Name">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <button name="signup">Sign Up</button>
            <p>Already have an account? <a href="index.php">Login</a></p>
        </form>
    </div>
</body>
</html>
<?php 
$servername = "localhost";
$username = "root";
$password = "";
$database = "chatting";

$conn = mysqli_connect($servername, $username, $password, $database);

if (isset($_POST['signup'])) {

    $fullname=  $_POST['fullname'];
    $password=  $_POST['password'];
    $email=  $_POST['email'];

    echo "login successfully";
 $sql = "INSERT INTO chats (full_name,emails,passwords)
            VALUES ('$fullname','$email','$password')";
 if ( mysqli_query($conn, $sql))
       {
        echo " Successful";
    } else {
       echo "Not successfully";
    }
        }     
?>