<?php 
include('db.php'); 
session_start();
$user = $_SESSION['user'];

// Handle the Upload
if(isset($_FILES['profile_photo'])) {
    $photo = $_FILES['profile_photo']['name'];
    move_uploaded_file($_FILES['profile_photo']['tmp_name'], $photo);
    mysqli_query($conn, "UPDATE users SET profile_pic='$photo' WHERE username='$user'");
}

// Get user data
$res = mysqli_query($conn, "SELECT profile_pic FROM users WHERE username='$user'");
$row = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <title>MusicHub | Profile Console</title>
    <style>
        body { background: #000; color: #00FF41; font-family: monospace; margin: 0; text-align: center; }
        
        /* The Big Instagram Style Cover Frame */
        .cover-frame {
            width: 100%; height: 250px;
            background: linear-gradient(to bottom, #1DB954aa, #000), url('photo.jpg');
            background-size: cover; background-position: center;
        }

        /* The Instagram Ring Profile Pic */
        .profile-ring {
            width: 130px; height: 130px;
            border: 4px solid #00FF41; /* The glowing 'Active' ring */
            border-radius: 50%; padding: 3px;
            margin: -65px auto 20px; /* Pulls it halfway up onto the cover */
            background: #000;
        }
        .profile-ring img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
        
        .upload-btn { background: #00FF41; color: #000; padding: 10px 20px; border: none; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="cover-frame"></div> <!-- The Top Frame -->
    
    

  
  

   <form id="uploadForm" action="profile.php" method="POST" enctype="multipart/form-data">
    <!-- Clicking the profile picture now opens the file selector -->
    <label for="file-input" style="cursor: pointer;">
        <div class="profile-ring">
            <img src="<?php echo $row['profile_pic']; ?>" alt="Profile">
        </div>
    </label>

    <!-- This is hidden, but 'onchange' tells it to submit the moment you pick a photo -->
    <input id="file-input" type="file" name="profile_photo" style="display: none;" onchange="document.getElementById('uploadForm').submit();">
    
    <p style="color: #00ff41; margin-top: 10px;">UPLOAD IMAGE</p>
</form>

    
    <br><br>
    <a href="index.php" style="color: #888; text-decoration: none;">← RETURN TO MUSIC HUB</a>
</body>
</html>
