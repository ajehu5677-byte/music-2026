<?php 
include('db.php'); 
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>MusicHub | Reels</title>
    <style>
        body { background: #000; color: #00FF41; font-family: monospace; margin: 0; display: flex; }
        
        /* reuse your sidebar style */
        .sidebar { width: 250px; height: 100vh; border-right: 1px solid #1DB95433; padding: 20px; }
        
        /* THE REELS ENGINE */
        .reels-feed {
            flex-grow: 1;
            height: 100vh;
            overflow-y: scroll;
            scroll-snap-type: y mandatory; /* The "Insta" Swipe Secret */
        }

        .reel-unit {
            height: 100vh;
            width: 100%;
            scroll-snap-align: start;
            position: relative;
            display: flex;
            justify-content: center;
            background: #000;
        }

       video { 
    height: 90vh; /* Keeps it tall but leaves room for the text */
    width: auto; 
    aspect-ratio: 9 / 16; /* This forces the TikTok/Reels shape */
    object-fit: cover; /* This crops it perfectly without stretching */
    border-radius: 15px; /* Makes it look like a modern app */
    box-shadow: 0 0 20px rgba(0, 255, 65, 0.2); /* Hacker glow */
}

        
        .insta-btn { background: #1DB954; color: black; padding: 10px; border-radius: 5px; text-decoration: none; }

@media (max-width: 768px) {
    body { flex-direction: column; } /* Stack sidebar on top of video */
    
    .sidebar { 
        width: 100%; height: auto; 
        border-right: none; border-bottom: 1px solid #333; 
    }

    .reels-feed { height: 80vh; }
    
    video { 
        width: 100vw; /* Full width on mobile */
        height: 100%; 
        border-radius: 0; /* Remove corners for full-screen look */
    }
}

        
    </style>
</head>
<body>

<div class="sidebar">
    <h2>MusicHub</h2>
    <a href="index.php" style="color: #00FF41;">← Back to Hub</a>
    <hr style="border: 0.1px solid #333; margin: 20px 0;">
    <p>Logged in as: <b><?php echo $user; ?></b></p>
</div>

<div class="reels-feed">
    <?php
    // This pulls any uploaded videos from your database
    $getVideos = mysqli_query($conn, "SELECT * FROM songs WHERE file_name LIKE '%.mp4%'");
    if(mysqli_num_rows($getVideos) > 0){
        while($row = mysqli_fetch_assoc($getVideos)) {
    ?>
        <section class="reel-unit">
            <video src="<?php echo $row['file_name']; ?>" loop autoplay muted></video>
            <div class="reel-info">
                <h3>@<?php echo $row['artist']; ?></h3>
                <p><?php echo $row['title']; ?></p>
                <a href="#" class="insta-btn"> ♥ Like</a>
            </div>
        </section>
    <?php 
        }
    } else {
        echo "<div style='padding: 50px;'><h1>No Reels Yet!</h1><p>Upload an MP4 file in your dashboard to see it here.</p></div>";
    }
    ?>
</div>

</body>
</html>
