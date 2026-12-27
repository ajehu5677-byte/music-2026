<?php include('db.php'); ?> <!-- This connects to your database -->

<!DOCTYPE html>
<html>
<head>
    <title>MusicHub | Sign Up</title>
    <style>
        body { background: black; color: #00FF41; font-family: monospace; text-align: center; padding-top: 50px; }
        input { background: #111; border: 1px solid #00FF41; color: #00FF41; padding: 10px; margin: 10px; width: 250px; }
        button { background: #00FF41; color: black; padding: 10px 20px; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <h1>CREATE  ACCOUNT</h1>
    <form action="signup.php" method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="register">INITIALIZE ACCOUNT</button>
    </form>

    <?php
    if(isset($_POST['register'])){
        $user = $_POST['username'];
        $email = $_POST['email'];
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // This hides the password!

        $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$pass')";
        
        if(mysqli_query($conn, $sql)){
            echo "<p style='color: white;'>User Created Successfully! Welcome to the Platform.</p>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    ?>
</body>
</html>
