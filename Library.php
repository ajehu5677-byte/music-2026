<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MusicHub - Your Library</title>
    <style>
        body { 
            background-color: #121212; 
            color: white; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 40px; 
        }
        .library-container { max-width: 800px; margin: auto; }
        
        /* White Glow on Cards */
        .song-card { 
            background: #181818; 
            padding: 20px; 
            border-radius: 12px; 
            margin-bottom: 15px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }
        .song-card:hover {
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2); /* Subtle White Glow */
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        /* White Glow on Back Button */
        .back-btn { 
            color: #ffffff; 
            text-decoration: none; 
            display: inline-block; 
            margin-bottom: 30px; 
            font-weight: 500;
            transition: 0.3s;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .back-btn:hover {
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.8); /* Glow effect */
            background: rgba(255, 255, 255, 0.1);
        }

        .download-btn { 
            background: #1DB954; 
            color: black; 
            padding: 10px 22px; 
            border-radius: 25px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.2s;
        }
        .download-btn:hover {
            background: #1ed760;
            transform: scale(1.05);
        }

        h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .subtitle { color: #b3b3b3; margin-bottom: 40px; }
    </style>
</head>
<body>

<div class="library-container">
    <a href="index.html" class="back-btn">← Back to Home</a>
    <h1>Library</h1>
    <p class="subtitle">Access your custom tracks below.</p>

    <!-- WZKY Added -->
    <div class="song-card">
        <div>
            <div style="font-weight: bold; font-size: 1.1em;">WZKY </div>
            <div style="color: #b3b3b3; font-size: 0.85em;">Ready for download</div>
        </div>
        <a href="YOUR_SHRINKME_LINK" class="download-btn">Download</a>
    </div>

    <!-- OFFROAD -->
    <div class="song-card">
        <div>
            <div style="font-weight: bold; font-size: 1.1em;">OFFROAD </div>
            <div style="color: #b3b3b3; font-size: 0.85em;">Ready for download</div>
        </div>
        <a href="YOUR_SHRINKME_LINK" class="download-btn">Download</a>
    </div>

    <!-- DRENT02 -->
    <div class="song-card">
        <div>
            <div style="font-weight: bold; font-size: 1.1em;">DRENT02 </div>
            <div style="color: #b3b3b3; font-size: 0.85em;">Ready for download</div>
        </div>
        <a href="YOUR_SHRINKME_LINK" class="download-btn">Download</a>
    </div>
</div>

</body>
</html>
