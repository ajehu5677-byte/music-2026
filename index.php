<?php 
session_start(); 
include('db.php'); 

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// NEW: Grab the profile picture for the logged-in user
$user = $_SESSION['user'];
$res = mysqli_query($conn, "SELECT profile_pic FROM users WHERE username='$user'");
$userData = mysqli_fetch_assoc($res);
$profilePic = $userData['profile_pic']; 
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>

<!-- The Digital Wallet Display -->
<div id="user-wallet" style="background: #1a1a1a; border: 1px solid #00ff41; padding: 15px; border-radius: 10px; margin: 10px 0; display: inline-block;">
    <span style="color: #888; font-size: 10px; text-transform: uppercase;">Total Web Money</span><br>
    <span style="color: #00ff41; font-size: 24px; font-weight: bold;">$ <span id="user-balance">0.00</span></span>
</div>



  * { box-sizing: border-box; margin: 0; padding: 0; }
  
  body { 
    background: #000; /* True Spotify Black */
    background: linear-gradient(to bottom, #1db95422, #121212 40%), url('photo.jpg') no-repeat center top/cover fixed;
    font-family: 'Segoe UI', sans-serif;
    color: white;
    height: 100vh;
    display: flex;
    overflow: hidden;
  }

  /* --- SIDEBAR --- */
  .sidebar { width: 240px; background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); padding: 20px; display: flex; flex-direction: column; gap: 20px; border-right: 1px solid #222; }
  .sidebar h2 { color: #1DB954; font-size: 24px; letter-spacing: -1px; }
  .sidebar a { color: #b3b3b3; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.2s; display: flex; align-items: center; gap: 10px; }
  .sidebar a:hover { color: #fff; }

  /* --- MAIN CONTENT --- */
  .main-content { flex: 1; overflow-y: auto; padding: 20px; padding-bottom: 100px; }

  /* --- UPDATED CAROUSEL --- */
.carousel-container { 
  width: 100%; 
  overflow: hidden; 
  margin-bottom: 30px; 
  /* Faded edges look professional */
  mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
  -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
}

.carousel-track { 
  display: flex; 
  width: max-content; /* Ensures the track is as wide as all images combined */
  animation: scrollRight 40s linear infinite; /* Increased time for a smoother "chill" speed */
}

.carousel-item { 
  width: 160px; 
  height: 160px; 
  margin-right: 20px; 
  border-radius: 8px; 
   background: url('photo.jpg') center/cover; 

  transition: 0.3s; 
  cursor: pointer;
  flex-shrink: 0; 
}

.carousel-item:hover { 
  transform: scale(1.05); 
  /* Changed to white to match your new visualizer */
  border: 2px solid rgba(255, 255, 255, 0.8); 
}

/* THE FIX: Move from a negative start to 0 to loop perfectly */
@keyframes scrollRight { 
  0% { transform: translateX(-50%); } 
  100% { transform: translateX(0%); } 
}



  /* Hero Section */
  .hero { display: flex; gap: 30px; align-items: flex-end; padding: 40px 0; }
  .hero img { width: 230px; height: 230px; border-radius: 4px; box-shadow: 0 8px 24px rgba(0,0,0,0.5); }
  .hero-text h1 { font-size: 72px; font-weight: 900; margin: 10px 0; letter-spacing: -3px; }

  /* --- PLAYLIST TABLE --- */
  .song-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
  .song-table th { text-align: left; color: #b3b3b3; border-bottom: 1px solid #282828; padding: 10px; font-size: 12px; text-transform: uppercase; }
  .song-table tr { transition: 0.2s; cursor: pointer; }
  .song-table tr:hover { background: rgba(255,255,255,0.1); }
  .song-table td { padding: 12px 10px; font-size: 14px; color: #b3b3b3; }
  .song-table td.title { color: #fff; font-weight: 500; }

  /* --- BOTTOM PLAYER --- */
  .player-bar { position: fixed; bottom: 0; left: 0; width: 100%; height: 90px; background: #000; border-top: 1px solid #282828; display: flex; align-items: center; padding: 0 20px; z-index: 1000; }
  audio { width: 40%; margin: 0 auto; filter: invert(100%); }

  @keyframes scrollLeft { 0% { transform: translateX(0); } 100% { transform: translateX(-800px); } }


body {
  background: linear-gradient(to bottom, #1db95433 0%, #121212 50%), url('photo.jpg') no-repeat center top/cover fixed;
}


/* Container for the bars */
.visualizer-container {
    display: flex;
    align-items: flex-end;
    gap: 3px; /* Clean, thin spacing between bars */
    height: 100px;
    padding: 10px;
}

/* Individual Bar Styling */
.vis-bar {
    flex: 1;
    /* Smooth fade: Solid white to 20% opacity white */
    background: linear-gradient(to top, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.2) 100%);
    border-radius: 4px 4px 0 0; /* Rounded tops for a modern look */
    
    /* The Secret to "Smooth": transition the height and opacity */
    transition: height 0.1s ease-out, opacity 0.3s ease;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.3); /* Subtle pro glow */

.sidebar-footer {
    margin-top: auto; /* Pushes it to the very bottom of the sidebar */
    padding: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1); /* Thin divider line */
}

.legal-link {
    font-size: 0.7rem;
    color: #b3b3b3;
    text-decoration: none;
    transition: 0.3s;
}

.legal-link:hover {
    color: #ffffff;
    text-decoration: underline;
}

}


@keyframes statusPulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.2); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}

.song-header:hover {
    background-color: #282828 !important;
    transition: 0.3s;
}

.song-header { color: white; cursor: pointer; transition: 0.3s; }
.song-header.active { color: #1DB954 !important; font-weight: bold; }
.dropdown-row { display: none; background: #1a1a1a; }


.mini-playlist {
    padding: 15px 30px;
    background: #181818;
    border-left: 4px solid #1DB954; /* That nice green line from your SS */
}

.mini-playlist ul {
    list-style: none;
    padding: 0;
    margin-top: 10px;
}

.mini-playlist li {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #282828;
    font-size: 0.9em;
}

.mini-playlist li:last-child {
    border-bottom: none;
}

.mini-playlist a {
    color: #1DB954;
    text-decoration: none;
    font-weight: bold;
}

.mini-playlist a:hover {
    text-decoration: underline;
}


/* This targets the whole page */
body {
    background-color: black !important; /* Forces background to black */
    color: #00FF41 !important;        /* The classic 'Matrix' Green */
    font-family: 'Courier New', Courier, monospace; /* 'Code' style font */
}

/* This makes all links look like glowing green code */
a {
    color: #00FF41 !important;
    text-decoration: none;
    border: 1px solid #00FF41;
    padding: 5px;
}

/* A cool 'glitch' effect when you hover over things */
a:hover {
    background-color: #00FF41;
    color: black !important;
    box-shadow: 0 0 15px #00FF41;
}


/* This makes all your music thumbnails the same size */
.thumbnail-image {
    width: 150px;
    height: 150px;
    object-fit: cover; /* This crops them so they don't look squished */
    border: 1px solid #00FF41; /* Adds that green hacker border */
}


td, th {
  padding: 15px; /* Adds space inside the rows */
  text-align: left;
  border-bottom: 1px solid #1db95433; /* Faint green lines between songs */
}



</style>
</head>


<body>

  <div class="sidebar">
    <a href="profile.php" style="text-decoration: none; color: inherit;">
    <div style="text-align: center; padding: 20px;">
        
        <!-- The Instagram Ring -->
        <div style="width: 80px; height: 80px; border: 2px solid #00FF41; border-radius: 50%; padding: 3px; margin: 0 auto 10px;">
            <img src="<?php echo $profilePic; ?>" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
        </div>

        <h2 style="color: #00FF41; font-size: 18px;"><?php echo $user; ?></h2>
    </div>
</a>


    <a href="index.php"> Home</a>
    
   <script async src="https://google.com"></script>

<div class="search-box-container" style="padding: 20px;">
  <form action="https://google.com" method="GET" target="_blank">
    <input type="text" name="q" id="home-search" placeholder="Search your music hub..." 
           style="width: 100%; max-width: 400px; padding: 10px; border-radius: 20px; border: 1px solid #00ff41; background: #282828; color: white;">
  </form>
</div>


<a href="shop.php" style="color: #00ff41; font-weight: bold; text-decoration: none;">🛒 OPEN VIRTUAL STORE</a>



 <a href="library.html"> Library</a>
    
<a href="mailto:ajehu5677@email.com" style="margin-top: 20px; font-size: 0.8rem; color: #b3b3b3;">Contact Support</a>

<a href="https://pacific-island-music.blogspot.com/" target="_blank" style="color: #1DB954; font-weight: bold;"> Official Blog</a>



    <div style="margin-top: 20px; border-top: 1px solid #282828; padding-top: 20px;">
        <p style="color:#b3b3b3; font-size:12px; margin-bottom:15px;">PLAYLISTS</p>
<!-- Create Playlist: Use a '#' if you want a popup, or a link to a 'login.html' -->



        <a href="login.html" class="nav-link">
   <i class="fa fa-plus-square"></i> Create Playlist
</a>

<!-- Liked Songs: Link this to a page that shows their favorites -->

        <a href="library.html" class="nav-link">
  

<a href="reels.php" style="color: #00FF41; font-weight: bold;"> REELS FEED</a>

    </div>
    </div>

<!-- THE UI BOX (Make sure this is inside your <body>) -->
<div id="airtime-bridge" style="background: #121212; color: #00ff41; font-family: sans-serif; padding: 25px; border-radius: 15px; border: 2px solid #00ff41; max-width: 400px; margin: 20px auto; float: right;">
    <h2 style="text-align: center; letter-spacing: 2px;">WEB MONEY BRIDGE</h2>
    <div style="background: #1a1a1a; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
        <label style="font-size: 11px; color: #888;">ENTER LEFTOVER VT:</label>
        <input type="number" id="vt-input" oninput="calculateUSD()" placeholder="e.g. 50" style="width: 100%; padding: 10px; background: #000; border: 1px solid #333; color: #00ff41; font-size: 20px;">
        <div style="margin-top: 15px; display: flex; justify-content: space-between;">
            <span>ESTIMATED USD:</span>
            <span id="usd-output" style="font-size: 24px; font-weight: bold;">$0.00</span>
            <span id="total-balance">6577.43</span>

        </div>
    </div>

<!-- THE REAL BANK BALANCE -->
<div style="text-align: center; margin-bottom: 15px; padding: 10px; border: 1px solid #333; border-radius: 10px;">
    <span style="color: #888; font-size: 11px;">MY TOTAL BALANCE:</span><br>
    <span id="user-balance" style="color: #00ff41; font-size: 30px; font-weight: bold;">$0.00</span>
</div>


    <div style="background: #1a1a1a; padding: 15px; border-radius: 10px;">
        <label style="font-size: 11px; color: #888;">PASTE SMS TRANSACTION ID:</label>
        <input type="text" id="sms-ref" placeholder="ID from SMS" style="width: 100%; padding: 10px; background: #000; border: 1px solid #333; color: #fff;">
        <button onclick="submitToFirebase()" style="width: 100%; padding: 15px; background: #00ff41; color: #000; border: none; border-radius: 5px; font-weight: bold; margin-top: 15px; cursor: pointer;">
            DEPOSIT TO WEB BALANCE
        </button>
        

    </div>
</div>

<!-- THE SHOP SECTION (UPDATED) -->
<div id="money-shop" style="background: #121212; color: #00ff41; padding: 20px; border: 2px solid #00ff41; border-radius: 15px; margin-top: 20px; width: 350px;">
    <h3 style="text-align: center; letter-spacing: 2px; margin-bottom: 20px;">VIRTUAL STORE</h3>
    
    <!-- MY ORDERS SECTION -->
<div id="orders-section" style="background: #121212; color: #00ff41; padding: 20px; border: 2px solid #00ff41; border-radius: 15px; margin-top: 20px; width: 350px;">
    <h3 style="text-align: center; letter-spacing: 2px; margin-bottom: 15px;">MY ORDERS</h3>
    
    <table style="width: 100%; border-collapse: collapse; font-size: 12px; text-align: left;">
        <thead>
            <tr style="border-bottom: 1px solid #333; color: #888;">
                <th style="padding: 5px;">ITEM</th>
                <th style="padding: 5px;">STATUS / CODE</th>
            </tr>
        </thead>
        <tbody id="orders-list">
            <!-- Orders will appear here automatically -->
            <tr>
                <td colspan="2" style="padding: 20px; text-align: center; color: #444;">No orders yet.</td>
            </tr>
        </tbody>
    </table>
</div>


    <div style="display: flex; flex-direction: column; gap: 20px; align-items: center;">
        
        <!-- Amazon Item -->
        <div style="background: #1a1a1a; padding: 15px; border-radius: 10px; width: 90%; text-align: center; border: 1px solid #333;">
            <div style="font-size: 30px; margin-bottom: 5px;">📦</div>
            <span style="font-size: 14px; font-weight: bold;">Amazon Card $5</span><br>
            <span style="color: #fff; font-size: 18px;">650 VT</span><br>
            <button onclick="buyProduct('Amazon $5', 5.00)" style="margin-top: 10px; background: #00ff41; color: black; border: none; padding: 8px 30px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%;">BUY</button>
        </div>

        <!-- Netflix Item -->
        <div style="background: #1a1a1a; padding: 15px; border-radius: 10px; width: 90%; text-align: center; border: 1px solid #333;">
            <div style="font-size: 30px; margin-bottom: 5px;">🎬</div>
            <span style="font-size: 14px; font-weight: bold;">Netflix Card $10</span><br>
            <span style="color: #fff; font-size: 18px;">1,300 VT</span><br>
            <button onclick="buyProduct('Netflix $10', 10.00)" style="margin-top: 10px; background: #00ff41; color: black; border: none; padding: 8px 30px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%;">BUY</button>
        </div>


        
    </div>
</div>




<!-- 1. The Libraries (Added "defer" to make them load correctly) -->
<script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-firestore-compat.js"></script>

<script>
// 2. We put everything inside an 'onload' window so it waits for the scripts
window.onload = function() {
    
    // Check if firebase loaded, if not, wait 1 second and try again
    if (typeof firebase === 'undefined') {
        console.log("Firebase still loading... retrying in 1s");
        setTimeout(window.onload, 1000);
        return;
    }

    const firebaseConfig = {
      apiKey: "AIzaSyDMvob5XlwE-X1ncw-urNz9ObXjkvpdYG8",
      authDomain: "music-hub-f7d5e.firebaseapp.com",
      databaseURL: "https://music-hub-f7d5e-default-rtdb.firebaseio.com",
      projectId: "music-hub-f7d5e",
      storageBucket: "music-hub-f7d5e.firebasestorage.app",
      messagingSenderId: "598736372596",
      appId: "1:598736372596:web:b99e257b0d7164d73c6221"
    };

    // Initialize
    firebase.initializeApp(firebaseConfig);
    window.db = firebase.firestore(); // Make db global so your button can see it
    console.log("Firebase is READY!");
    firebase.auth().onAuthStateChanged((user) => {
    if (user) {
        console.log("Logged in user UID is:", user.uid);
    // THIS IS THE REAL-TIME LISTENER
// It watches Firebase and updates your $0.00 automatically
// To this:
window.db.collection("deposits")
  .where("userId", "==", user.uid)
  .where("status", "==", "approved") 
  .onSnapshot((querySnapshot) => {
      let totalUSD = 0;
      
      querySnapshot.forEach((doc) => {
          // Add up all approved deposits
          totalUSD += parseFloat(doc.data().usd_value);
      });

      console.log("Balance Updated: $" + totalUSD);
      
      // Update the green text on your screen
      const balanceDisplay = document.getElementById('user-balance');
      if (balanceDisplay) {
          balanceDisplay.innerText = totalUSD.toFixed(2);
    }
    });



// PASTE THE LISTENER HERE (Inside the brackets)
window.db.collection("deposits")
  .where("userName", "==", "Jehu") 
  .where("status", "==", "approved") 
  .onSnapshot((querySnapshot) => {
      let totalUSD = 0;
      querySnapshot.forEach((doc) => {
          totalUSD += parseFloat(doc.data().usd_value);
      });
      const balanceDisplay = document.getElementById('user-balance');
      if (balanceDisplay) {
          balanceDisplay.innerText = totalUSD.toFixed(2);
      }
  });

// This is now your Line 70+ (The closing bracket)
}; 

// Line 72: Your Button Function starts...
function submitToFirebase() {


};



// 3. Your Button Function
function submitToFirebase() {
    const vtAmount = document.getElementById('vt-input').value;
    const refID = document.getElementById('sms-ref').value;

    if (!window.db) {
        alert("App is still loading, please wait 2 seconds.");
        return;
    }

    if (vtAmount < 50 || refID === "") {
        alert("Enter amount and SMS Ref!");
        return;
    }

    window.db.collection("deposits").add({
    userId: firebase.auth().currentUser.uid,
        vt_amount: Number(vtAmount),
        usd_value: (vtAmount * 0.0084).toFixed(2),
        sms_reference: refID,
        status: "pending",
        timestamp: firebase.firestore.FieldValue.serverTimestamp()
    })
    .then(() => {
        alert("SUCCESS! Data is in Firebase.");
        document.getElementById('vt-input').value = "";
        document.getElementById('sms-ref').value = "";
    })
    .catch((error) => {
        alert("Error: " + error.message);
    });
}

function calculateUSD() {
    const vt = document.getElementById('vt-input').value;
    document.getElementById('usd-output').innerText = "$" + (vt * 0.0084).toFixed(2);

            // POWER VERSION: WATCH FOR PURCHASES
    window.db.collection("purchases")
      .where("userId", "==", firebase.auth().currentUser.uid)
      // We removed the .orderBy for a second to make sure it loads first
      .onSnapshot((querySnapshot) => {
          console.log("Found " + querySnapshot.size + " orders in database.");
          const ordersList = document.getElementById('orders-list');
          
          if (querySnapshot.empty) {
              ordersList.innerHTML = '<tr><td colspan="2" style="padding:20px;text-align:center;color:#444;">No orders found. Check userName!</td></tr>';
              return;
          }

          ordersList.innerHTML = ""; 
          querySnapshot.forEach((doc) => {
              const data = doc.data();
              const statusColor = data.status.includes("-") ? "#00ff41" : "#ffae00"; 
              
              ordersList.innerHTML += `
                <tr style="border-bottom: 1px solid #222;">
                    <td style="padding: 10px 5px;">${data.item}</td>
                    <td style="padding: 10px 5px; color: ${statusColor}; font-weight: bold; font-family: monospace;">${data.status}</td>
                </tr>
              `;
          });
      }, (error) => {
          console.error("Orders Error:", error);
      });


}


     });
}
</script>



    </div>


  <div class="main-content">
    <div class="carousel-container">
  <div class="carousel-track">
  <!-- GROUP 1 -->
  <div class="carousel-item" style="background-image: url('photo.jpg');" data-src="song1.mp3" data-title="Midnight Dreams" data-artist="OFFROAD"></div>
  <div class="carousel-item" style="background-image: url('photo2.jpg');" data-src="song2.mp3" data-title="Summer Chill" data-artist="Drent02"></div>
  <div class="carousel-item" style="background-image: url('photo3.jpg');" data-src="song3.mp3" data-title="Pacific Chill" data-artist="WZKY"></div>
  <div class="carousel-item" style="background-image: url('photo4.jpg');" data-src="song4.mp3" data-title="Neon Nights" data-artist="Drent02"></div>
  <div class="carousel-item" style="background-image: url('photo5.jpg');" data-src="song5.mp3" data-title="Cloud Walker" data-artist="WZKY"></div>
  <div class="carousel-item" style="background-image: url('photo6.jpg');" data-src="song6.mp3" data-title="Echo Bass" data-artist="OFFROAD"></div>
<div class="carousel-item" style="background-image: url('photo7.jpg');" data-src="song3.mp3" data-title="Pacific Chill" data-artist="WZKY"></div>
<div class="carousel-item" style="background-image: url('photo8.jpg');" data-src="song3.mp3" data-title="Reggaeton Chill" data-artist="Drent02"></div>
<div class="carousel-item" style="background-image: url('photo9.jpg');" data-src="song3.mp3" data-title="Mashup Chill" data-artist="OFFROAD"></div>
<div class="carousel-item" style="background-image: url('photo10.jpg');" data-src="song3.mp3" data-title="Guitar" data-artist="Drent02"></div>
<div class="carousel-item" style="background-image: url('photo11.jpg');" data-src="song3.mp3" data-title="Halloween" data-artist="OFFROAD"></div>
<div class="carousel-item" style="background-image: url('photo12.jpg');" data-src="Song.mp3" data-title="Sad Beat" data-artist="WZKY"></div>


  <!-- GROUP 2 (EXACT DUPLICATE FOR INFINITY LOOP) -->
  <div class="carousel-item" style="background-image: url('photo.jpg');" data-src="song1.mp3" data-title="Midnight Dreams" data-artist="OFFROAD"></div>
  <div class="carousel-item" style="background-image: url('photo2.jpg');" data-src="song2.mp3" data-title="Summer Chill" data-artist="Drent02"></div>
  <div class="carousel-item" style="background-image: url('photo3.jpg');" data-src="song3.mp3" data-title="Pacific Chill" data-artist="WZKY"></div>
  <div class="carousel-item" style="background-image: url('photo4.jpg');" data-src="song4.mp3" data-title="Neon Nights" data-artist="Drent02"></div>
  <div class="carousel-item" style="background-image: url('photo5.jpg');" data-src="song5.mp3" data-title="Cloud Walker" data-artist="WZKY"></div>
  <div class="carousel-item" style="background-image: url('photo6.jpg');" data-src="song6.mp3" data-title="Echo Bass" data-artist="OFFROAD"></div>
<div class="carousel-item" style="background-image: url('photo7.jpg');" data-src="song3.mp3" data-title="Pacific Chill" data-artist="WZKY"></div>
<div class="carousel-item" style="background-image: url('photo8.jpg');" data-src="song3.mp3" data-title="Reggaeton Chill" data-artist="Drent02"></div>
<div class="carousel-item" style="background-image: url('photo9.jpg');" data-src="song3.mp3" data-title="Mashup Chill" data-artist="OFFROAD"></div>
<div class="carousel-item" style="background-image: url('photo10.jpg');" data-src="song3.mp3" data-title="Guitar" data-artist="Drent02"></div>
<div class="carousel-item" style="background-image: url('photo11.jpg');" data-src="song3.mp3" data-title="Halloween" data-artist="OFFROAD"></div>
<div class="carousel-item" style="background-image: url('photo12.jpg');" data-src="Song.mp3" data-title="Sad Beat" data-artist="WZKY"></div>

</div>

</div>

    <div class="hero">
      <img src="photo3.jpg" id="mainHeroImage">

      <div class="hero-text">
        <p style="font-size:12px; font-weight:bold;">01 PLAYLIST</p>
        <h1>Pacific Chill</h1>
        <p style="color:#b3b3b3;">WZKY, OFFROAD, Drent and more • 2026</p>

      </div>

<div style="margin-top: 25px; display: flex; gap: 15px; align-items: center;">
    <!-- The Main Action Button -->
    <a href="https://shrinkme.click/SJOBFZ8" target="_blank" 
       style="background: #1DB954; color: black; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s;"
       onmouseover="this.style.transform='scale(1.05)'; this.style.backgroundColor='#1ed760';" 
       onmouseout="this.style.transform='scale(1)'; this.style.backgroundColor='#1DB954';">
       Download Here
    </a>
    
    <!-- Heart Icon for Style -->
    <span style="font-size: 30px; color: #1DB954; cursor: pointer;"></span>
</div>





    </div>

    <table class="song-table">
      <thead>
        <tr><th>PlayList</th><th>Title</th><th>Album</th><th>Duration</th></tr>
      </thead>
      
<!-- DRENT02 Section -->
<tr class="song-header" id="header-drent" onclick="toggleMusic('drent-list', 'header-drent')">
    <td>1</td>
    <td>DRENT02</td>
    <td>Pacific Vibes</td>
    <td>3:45</td>
</tr>
<tr id="drent-list" class="dropdown-row">
    <td colspan="4">
        <div class="mini-playlist">
            <p><strong>DRENT02 Tracklist:</strong></p>
            <ul>
                <li><span>01. DRENT02 - Original Mix</span> <a href="YOUR_LINK">Play</a></li>
                <li><span>02. DRENT02 - Slowed + Reverb</span> <a href="YOUR_LINK">Play</a></li>
                <li><span>03. DRENT02 - Instrumental</span> <a href="YOUR_LINK">Download</a></li>
            </ul>
        </div>
    </td>
</tr>

<!-- OFFROAD Section -->
<tr class="song-header" id="header-offroad" onclick="toggleMusic('offroad-list', 'header-offroad')">
    <td>2</td>
    <td>OFFROAD</td>
    <td>Mashup</td>
    <td>4:12</td>
</tr>
<tr id="offroad-list" class="dropdown-row">
    <td colspan="4">
        <div class="mini-playlist">
            <p><strong>OFFROAD Tracklist:</strong></p>
            <ul>
                <li><span>01. OFFROAD - Radio Edit</span> <a href="YOUR_LINK">Play</a></li>
                <li><span>02. OFFROAD - Extended Mix</span> <a href="YOUR_LINK">Play</a></li>
                <li><span>03. OFFROAD - Vocal Stem</span> <a href="YOUR_LINK">Download</a></li>
            </ul>
        </div>
    </td>
</tr>

<!-- WZKY Section -->
<tr class="song-header" id="header-wzky" onclick="toggleMusic('wzky-list', 'header-wzky')">
    <td>3</td>
    <td>WZKY</td>
    <td>Chill</td>
    <td>5:01</td>
</tr>
<tr id="wzky-list" class="dropdown-row">
    <td colspan="4">
        <div class="mini-playlist">
            <p><strong>WZKY Tracklist:</strong></p>
            <ul>
                <li><span>01. WZKY - Nightcore</span> <a href="YOUR_LINK">Play</a></li>
                <li><span>02. WZKY - Lo-fi Version</span> <a href="YOUR_LINK">Play</a></li>
                <li><span>03. WZKY - Piano Cover</span> <a href="YOUR_LINK">Download</a></li>
            </ul>
        </div>
    </td>
</tr>


    </table>
  </div>

  <div class="player-bar">

    <div style="width: 30%; display: flex; align-items: center; gap: 15px;">
        <!-- Inside your player-bar (bottom left) -->
<img id="nowPlayingImg" src="photo3.jpg" style="width:55px; border-radius:4px;">

        <div><p style="font-size:14px;">Now Playing</p><p style="font-size:12px; color:#b3b3b3;"></p></div>







<!-- Professional Footer Link for Legal -->
<div class="sidebar-footer">
    
</div>

<div class="sidebar-footer">
    <a href="about.html" class="legal-link">About Us</a> 
    <a href="privacy-policy.html" class="legal-link">Privacy Policy</a> 
    <a href="terms.html" class="legal-link">Terms</a>

</div>


    </div>

<!-- The Bar Visualizer -->
<div id="visualizer-container" style="display: flex; align-items: flex-end; justify-content: center; height: 100px; gap: 3px; margin-bottom: 20px;">
  <!-- JavaScript will generate the bars here -->
</div>

    <audio controls><source src="Song.mp3" type="audio/mpeg"></audio>
    <div style="width: 30%; text-align: right;"></div>
  </div>

  

<script>
(function() {
  const audio = document.querySelector("audio");
  const container = document.getElementById("visualizer-container");
  const NBR_OF_BARS = 60; // More bars for a smoother look
  
  // Create the bars
  for (let i = 0; i < NBR_OF_BARS; i++) {
    const bar = document.createElement("div");
    bar.style.width = "4px";
    bar.style.background = "#1DB954"; 
    bar.style.borderRadius = "5px";
    // This is the secret for "Smooth" movement
    bar.style.transition = "height 0.15s ease-out"; 
    container.appendChild(bar);
  }

  const bars = container.children;
  let context, src, analyser, dataArray;

  audio.onplay = function() {
    if (!context) {
      context = new (window.AudioContext || window.webkitAudioContext)();
      src = context.createMediaElementSource(audio);
      analyser = context.createAnalyser();
      src.connect(analyser);
      analyser.connect(context.destination);
      
      // ICT Pro Secret: SmoothingTimeConstant (0.0 to 1.0)
      // 0.8 makes it move like a calm ocean wave
      analyser.smoothingTimeConstant = 0.8; 
      analyser.fftSize = 256;
      dataArray = new Uint8Array(analyser.frequencyBinCount);
      renderFrame();
    }
  };

  function renderFrame() {
    requestAnimationFrame(renderFrame);
    analyser.getByteFrequencyData(dataArray);
    
    for (let i = 0; i < NBR_OF_BARS; i++) {
      const v = dataArray[i];
      const h = (v / 255) * 80; // Shorter height for "Soft" feel
      // Using Math.sin to make the edges shorter than the middle
      bars[i].style.height = Math.max(8, h) + "px";
      // Optional: Change opacity based on height for extra "Softness"
      bars[i].style.opacity = Math.max(0.3, v / 255);

    }

document.querySelectorAll('.carousel-item').forEach(item => {
  item.addEventListener('click', function() {
    const audio = document.querySelector("audio");
    const playerBar = document.querySelector(".player-bar"); // This finds your bottom bar
    const titleText = document.querySelector(".hero-text h1");
    const artistText = document.querySelector(".hero-text p");
    

    // Get the data we put in the HTML
    const newSrc = this.getAttribute('data-src');
    const newTitle = this.getAttribute('data-title');
    const newArtist = this.getAttribute('data-artist');

    // Apply the changes and play
    if (newSrc) {
      if (playerBar) playerBar.style.display = "flex"; // This makes the bar APPEAR
      audio.src = newSrc;
      audio.play();
      if(titleText) titleText.innerText = newTitle;
      if(artistText) artistText.innerText = newArtist;
    }
  });
});


  }

})();
</script>




<script>
const searchBar = document.getElementById('home-search');

searchBar.addEventListener('input', () => {
    let filter = searchBar.value.toLowerCase().trim();
    
    // This specifically targets the rows in your "song-table"
    const rows = document.querySelectorAll('.song-table tr');

    rows.forEach((row, index) => {
        // Skip the first row if it's the header (TITLE, ALBUM, etc.)
        if (index === 0) return;

        let text = row.innerText.toLowerCase();
        
        if (text.includes(filter)) {
            row.style.display = ""; // Show
        } else {
            row.style.display = "none"; // Hide
        }
    });

    // Handle "No Results" message
    const noResults = document.getElementById('no-results');
    const table = document.querySelector('.song-table');
    let hasVisibleRows = Array.from(rows).slice(1).some(r => r.style.display !== 'none');

    if (!hasVisibleRows && filter !== "") {
        noResults.style.display = "block";
        table.style.display = "none";
    } else {
        noResults.style.display = "none";
        table.style.display = "table";
    }
});
</script>



<script>
function toggleMusic(id) {
    // 1. Find all rows that are currently expanded (visible)
    const allDropdowns = document.querySelectorAll('.dropdown-row');
    const targetElement = document.getElementById(id);

    // 2. Hide everything else first
    allDropdowns.forEach(row => {
        if (row.id !== id) {
            row.style.display = "none";
        }
    });

    // 3. Toggle the one you clicked
    if (targetElement.style.display === "none" || targetElement.style.display === "") {
        targetElement.style.display = "table-row";
    } else {
        targetElement.style.display = "none";
    }
}
</script>



<script>
function toggleMusic(listId, headerId) {
    const allDropdowns = document.querySelectorAll('.dropdown-row');
    const allHeaders = document.querySelectorAll('.song-header');
    const targetList = document.getElementById(listId);
    const targetHeader = document.getElementById(headerId);

    // Check if the one we clicked is already open
    const isOpening = targetList.style.display === "none" || targetList.style.display === "";

    // 1. Reset everything to White and Hidden
    allDropdowns.forEach(list => list.style.display = "none");
    allHeaders.forEach(header => header.classList.remove('active'));

    // 2. If we were opening it, make it Green and Visible
    if (isOpening) {
        targetList.style.display = "table-row";
        targetHeader.classList.add('active');
    }
}
</script>




<script>
    var mainHero = document.getElementById('mainHeroImage');
var nowPlayingImg = document.getElementById('nowPlayingImg');
var carouselItems = document.querySelectorAll('.carousel-item');

carouselItems.forEach(function(item) {
    item.addEventListener('click', function() {
        // 1. Get the background image from the floating pic
        var bg = window.getComputedStyle(this).backgroundImage;
        var url = bg.replace(/url\(["']?/, '').replace(/["']?\)$/, '');

        // 2. Change the big Pacific Chill image
        if (mainHero) {
            mainHero.src = url;
        }

        // 3. Change the small bottom-left image
        if (nowPlayingImg) {
            nowPlayingImg.src = url;
        }
    });
});

</script>

<script>
// This is the JavaScript function that runs when they click the button
function requestMobileTopUp() {
    const amount = document.getElementById('deposit-amount').value;
    const provider = document.getElementById('provider-select').value;

    if (amount === "" || amount <= 0) {
        alert("Please enter a valid amount.");
        return;
    }

    // This alert simulates the payment process
    alert("Requesting " + amount + " VT via " + provider + ". Please wait for the prompt on your phone...");

    // In the future, this is where we will add the code to connect to Firebase
    console.log("Payment initiated for: " + amount + " to " + provider);
}

// ADD THIS AT THE BOTTOM OF YOUR SCRIPT TAG
function buyProduct(itemName, priceUSD) {
    console.log("Buy button clicked for: " + itemName); // This checks if the button works

    // 1. Get balance from your green $0.00 text
    const balanceElement = document.getElementById('user-balance');
    
    // Safety check: if the balance element isn't found, use 0
    const currentBalance = balanceElement ? parseFloat(balanceElement.innerText) : 0;

    // 2. The Logic
    if (currentBalance < priceUSD) {
        alert("❌ INCOMPLETE BALANCE!\n\nYou have $" + currentBalance.toFixed(2) + ".\nYou need $" + priceUSD.toFixed(2) + " for " + itemName + ".\n\nPlease deposit more VT credit.");
        return;
    }

    // 3. Confirm Purchase
    if (confirm("Confirm purchase of " + itemName + " for $" + priceUSD + "?")) {
        // Use the global db variable
        db.collection("purchases").add({
            userName: "Jehu",
            item: itemName,
            priceUSD: priceUSD,
            status: "waiting_for_code",
            timestamp: firebase.firestore.FieldValue.serverTimestamp()
        })
        .then(() => {
            alert("✅ ORDER PLACED!\nWe will verify your balance and send the code to your login.");
        })
        .catch((error) => {
            alert("Error: " + error.message);
        });
    }
}


// Ensure your Firebase initialization (db) is defined above this block
import { db } from "./firebase-config.js"; 
import { collection, addDoc, serverTimestamp } from "https://gstatic.com";

// 1. Hook onto your deposit button
const depositBtn = document.querySelector('.main-btn, #depositButton, button[type="submit"]'); 

if (depositBtn) {
    depositBtn.addEventListener('click', async (e) => {
        e.preventDefault();

        // 2. Grab the inputs (Adjust these IDs if they match your HTML names!)
        const amountField = document.querySelector('input[placeholder="e.g. 50"]');
        const smsField = document.querySelector('input[placeholder="ID from SMS"]');

        if (!amountField || !smsField || amountField.value === "" || smsField.value === "") {
            alert("Enter amount and SMS Refil");
            return;
        }

        try {
            // 3. Match your exact Firestore screenshot structure
            const depositData = {
                sms_reference: smsField.value,
                status: "approved",
                timestamp: serverTimestamp(),
                usd_value: (parseFloat(amountField.value) * 0.0084).toFixed(2), // Converts VT to USD
                userName: "Jehu", 
                vt_amount: parseInt(amountField.value)
            };

            // 4. Send directly to your 'deposits' collection
            await addDoc(collection(db, "deposits"), depositData);
            
            alert("Deposit successful! Document added to Firestore.");
            
            // Clean fields
            amountField.value = "";
            smsField.value = "";

        } catch (error) {
            console.error("Firebase error: ", error);
            alert("Firebase error: " + error.message);
        }
    });
}



</script>




</body>
</html>
