<?php 
include('db.php'); 

if(isset($_POST['upload'])){
    $title = $_POST['title'];
    $artist = $_POST['artist'];
    
    // Handle the Files
    $audio = $_FILES['audio']['name'];
    $image = $_FILES['image']['name'];
    
    // Move files to your project folder
    move_uploaded_file($_FILES['audio']['tmp_name'], $audio);
    move_uploaded_file($_FILES['image']['tmp_name'], $image);

    // Save the info to the database
    $sql = "INSERT INTO songs (title, artist, file_name, image_name) VALUES ('$title', '$artist', '$audio', '$image')";
    
    if(mysqli_query($conn, $sql)){
        echo "<p style='color: #00FF41;'>SONG UPLOADED TO PLATFORM!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>MusicHub | Upload</title>
    <style>
        body { background: black; color: #00FF41; font-family: monospace; text-align: center; padding: 50px; }
        input { background: #111; border: 1px solid #00FF41; color: #00FF41; padding: 10px; margin: 10px; width: 300px; }
        button { background: #00FF41; color: black; padding: 15px; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <h1>ARTIST UPLOAD CONSOLE</h1>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Song Title" required><br>
        <input type="text" name="artist" placeholder="Artist Name" required><br>
        <label>Select MP3:</label><br><input type="file" name="audio" accept=".mp3" required><br>
        <label>Select Cover Photo:</label><br><input type="file" name="image" accept="image/*" required><br>
        <button type="submit" name="upload">UPLOAD TO HUB</button>
    </form>
    <br><a href="index.php" style="color:white;">Back to Music Hub</a>
</body>
</html>
