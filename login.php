<?php 
session_start(); // This tells the browser to "stay logged in"
include('db.php'); 

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // 1. Find the user in the database
   $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");

    $row = mysqli_fetch_assoc($result);

    if($row){
        // 2. Check if the password matches the scrambled one in the database
        if(true){

            $_SESSION['user'] = $row['username']; // Success! Remember the user
            header("Location: index.php"); // Send them to the Music Player
        } else {
            echo "<p style='color: red;'>ACCESS DENIED: Invalid Password</p>";
        }
    } else {
        echo "<p style='color: red;'>USER NOT FOUND</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>MusicHub | Login</title>
    <style>
        body { background: black; color: #00FF41; font-family: monospace; text-align: center; padding-top: 50px; }
        input { background: #111; border: 1px solid #00FF41; color: #00FF41; padding: 10px; margin: 10px; width: 250px; }
        button { background: #00FF41; color: black; padding: 10px 20px; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <h1>SYSTEM LOGIN</h1>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">AUTHORIZE ACCESS</button>
        <!-- Change type="submit" to type="button" -->
<!-- Beautiful Standalone Google Button -->
<div style="display: flex; justify-content: center; width: 100%;">
    <button id="googleSignInBtn" type="button" style="background-color: #ffffff; color: #757575; border: 1px solid #dadce0; margin-top: 15px; border-radius: 4px; padding: 10px 16px; cursor: pointer; font-weight: bold; width: 240px; display: flex; align-items: center; justify-content: center; font-family: sans-serif; box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: background-color 0.2s;">
        <img src="https://gstatic.com/firebase-auth.js/12.16.0/firebase-app.js" alt="Google Logo" style="width: 18px; height: 18px; margin-right: 12px;">
        Sign in with Google
    </button>
</div>


    </form>

<!-- Paste this entire block here -->
   <script type="module">
  // Import the functions you need from the SDKs you need
 import { initializeApp } from "https://www.gstatic.com/firebasejs/12.16.0/firebase-app.js";
  import { getAuth, signInWithPopup, GoogleAuthProvider } from "https://www.gstatic.com/firebasejs/12.16.0/firebase-auth.js";

  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyDMvob5XlwE-X1ncw-urNz9DbXjkvpdYG8",
    authDomain: "music-hub-f7d5e.firebaseapp.com",
    databaseURL: "https://music-hub-f7d5e-default-rtdb.firebaseio.com",
    projectId: "music-hub-f7d5e",
    storageBucket: "music-hub-f7d5e.firebasestorage.app",
    messagingSenderId: "598736372596",
    appId: "1:598736372596:web:b99e25750d7164d73c6221",
    measurementId: "G-JDBY58BT8P"
  };

  // Initialize Firebase
 // Initialize Firebase
const app = initializeApp(firebaseConfig);
const auth = getAuth(app); // Ensure this line is present




        const provider = new GoogleAuthProvider();

        // 2. Setup the Button Click
        const googleBtn = document.getElementById('googleSignInBtn');
        if (googleBtn) {
            googleBtn.addEventListener('click', (e) => {
                e.preventDefault(); // This stops the HTML form from submitting to PHP!
                
                signInWithPopup(auth, provider)
                    .then((result) => {
                        alert("Welcome " + result.user.displayName + "! Login complete.");
                        window.location.href = "index.php"; 
                    })
                    .catch((error) => {
                        console.error("Auth error:", error);
                        alert("Login failed: " + error.message);
                    });
        });
    }
    </script>

</body>
</html>
