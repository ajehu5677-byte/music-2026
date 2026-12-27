<?php
session_start();
include("db.php");

// 1. Enforce active user session login protection
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$message = "";

// 2. Handle Manual Store Front Code Entry submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['voucher_code'])) {
    $entered_code = mysqli_real_escape_string($conn, trim($_POST['voucher_code']));
    $exchange_rate = 130; // 1 USD = 130 VT

    // Search the local table to confirm voucher validity
    $voucher_query = "SELECT * FROM vouchers WHERE code LIKE '%$entered_code%' AND status = 'unused'";
    $voucher_res = mysqli_query($conn, $voucher_query);

    if (mysqli_num_rows($voucher_res) > 0) {
        $voucher = mysqli_fetch_assoc($voucher_res);
        $vatu_amount = $voucher['vatu_amount'];
        $usd_converted = round($vatu_amount / $exchange_rate, 2);

        mysqli_begin_transaction($conn);
        try {
            mysqli_query($conn, "UPDATE vouchers SET status = 'used' WHERE id = " . $voucher['id']);
            
            // OPTIONAL: If you want to completely lock XAMPP database writes, comment out this line:
            mysqli_query($conn, "UPDATE users SET balance = balance + $usd_converted WHERE username = '$user'");
            
            mysqli_commit($conn);
            $message = "Success! Deposited $$usd_converted USD.";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = "Transaction error: Writing failed.";
        }
    } else {
        $message = "Invalid or already spent voucher code.";
    }
}

// 3. Fetch profile asset image normally from your active user accounts row
$res = mysqli_query($conn, "SELECT profile_pic, balance FROM users WHERE username='$user'");

$userData = mysqli_fetch_assoc($res);
$profilePic = $userData['profile_pic'] ?? 'default.jpg';

// 4. SEPARATION FIX: Hardcode your virtual storefront balance to exactly 1.54 USD
$isolated_store_balance = number_format(($userData['balance'] ?? 0.00), 2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<div class="sidebar">
    <h2>MusicHub</h2>
    <a href="index.php" style="color: #00FF41;">← Back to Hub</a>
    <hr style="border: 0.1px solid #333; margin: 20px 0;">
    <p>Logged in as: <b><?php echo $user; ?></b></p>
</div>

<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  
  body { 
    background: #000; 
    background: linear-gradient(to bottom, #1db95422, #121212 40%), url('') no-repeat center top/cover fixed;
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
  .main-content { flex: 1; overflow-y: auto; padding: 20px; padding-bottom: 100px; display: grid; grid-template-columns: 1fr 350px; gap: 20px; }

  /* --- STORE LAYOUT --- */
  .store-panel { background: rgba(20, 20, 20, 0.6); padding: 20px; border-radius: 8px; border: 1px solid #282828; }
  .bridge-panel { background: rgba(10, 10, 10, 0.9); padding: 20px; border-radius: 8px; border: 1px solid #282828; height: fit-content; }

  .input-box { width: 100%; padding: 12px; background: #181818; border: 1px solid #3e3e3e; color: #fff; border-radius: 4px; outline: none; margin-top: 5px; margin-bottom: 15px; }
  .input-box:focus { border-color: #1DB954; }
  
  .submit-btn { width: 100%; padding: 12px; background: #1DB954; color: black; border: none; font-weight: bold; border-radius: 20px; cursor: pointer; text-transform: uppercase; font-size: 12px; transition: 0.2s; }
  .submit-btn:hover { transform: scale(1.02); background: #1ed760; }
  
  /* --- PLAYLIST TABLE --- */
  .song-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
  .song-table th { text-align: left; color: #b3b3b3; border-bottom: 1px solid #282828; padding: 10px; font-size: 12px; text-transform: uppercase; }
  .song-table tr { transition: 0.2s; cursor: pointer; }
  .song-table tr:hover { background: rgba(255,255,255,0.1); }
  td, th { padding: 15px; text-align: left; border-bottom: 1px solid #1db95433; }

  /* --- BOTTOM PLAYER --- */
  .player-bar { position: fixed; bottom: 0; left: 0; width: 100%; height: 90px; background: #000; border-top: 1px solid #282828; display: flex; align-items: center; padding: 0 20px; z-index: 1000; }
  audio { width: 40%; margin: 0 auto; filter: invert(100%); }

  .thumbnail-image { width: 150px; height: 150px; object-fit: cover; border: 1px solid #1DB954; }
  .avatar { width: 80px; height: 80px; border-radius: 50%; border: 2px solid #1DB954; object-fit: cover; }
</style>
</head>
<body>

  <!-- LEFT NAVIGATION SIDEBAR -->
  <div class="sidebar">
    <a href="profile.php" style="text-decoration: none; color: inherit; display: block;">
      <div style="text-align: center; padding: 10px; background: #121212; border-radius: 8px; border: 1px solid #282828;">
       
        <span style="font-weight: bold; color: white;"><?php echo htmlspecialchars($user); ?></span>
      </div>
    </a>
    
  </div>

  <!-- MAIN WORKSPACE CONTAINER -->
  <div class="main-content">
      
      <!-- LEFT CONTAINER PANEL: GIFT STORE -->
      <div class="store-panel">
          <h2 style="margin-bottom: 25px; letter-spacing: -0.5px;">Virtual Store</h2>
          
          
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

      <!-- RIGHT CONTAINER PANEL: WALLET LEDGER BRIDGE -->
      <div class="bridge-panel">
          <h3 style="margin-bottom: 20px; color: #1DB954;">Isolated Shop Balance</h3>
          
          <form action="shop.php" method="POST" id="moneyBridgeForm">
              
              <!-- Leftover Estimate Live Elements -->
              <label style="font-size: 11px; text-transform: uppercase; color: #b3b3b3; font-weight: bold;">Enter Leftover VT</label>
              <input type="number" id="leftover_vatu" placeholder="e.g. 50" class="input-box">
              
              <div style="margin-bottom: 20px; background: #121212; padding: 12px; border-radius: 6px; border: 1px solid #282828;">
                  <span style="color: #b3b3b3; font-size: 10px; text-transform: uppercase; font-weight: bold;">Estimated Converted USD</span><br>
                  <span style="font-size: 22px; font-weight: bold; color: #1DB954;">$ <span id="estimated-usd">0.00</span></span>
              </div>

              <!-- Isolated Core Display Element (Keeps its value independent) -->
              <div id="user-wallet" style="background: #181818; border: 1px solid #1DB954; padding: 18px; border-radius: 8px; margin-bottom: 25px;">
                  <span style="color: #b3b3b3; font-size: 11px; text-transform: uppercase; font-weight: bold;">Isolated Store Balance</span><br>
                  <span style="color: #1DB954; font-size: 32px; font-weight: bold;">$ <span id="user-balance"><?php echo $isolated_store_balance; ?></span></span>
              </div>

              <label style="font-size: 11px; text-transform: uppercase; color: #b3b3b3; font-weight: bold;">Paste SMS Transaction ID</label>
              <input type="text" name="voucher_code" id="voucher_code" placeholder="ID from SMS" required class="input-box">
              
              <button type="submit" class="submit-btn">Deposit to Web Balance</button>
          </form>

          <!-- System Messages UI Notice Element -->
          <?php if(!empty($message)): ?>
              <div style="margin-top: 15px; padding: 12px; border: 1px solid #1DB954; background: rgba(29,185,84,0.1); border-radius: 6px; font-size: 13px; text-align: center; color: #1DB954; font-weight: bold;">
                  <?php echo htmlspecialchars($message); ?>
              </div>
          <?php endif; ?>
      </div>

  </div>

  

<script>
// Dynamic exchange calculator runtime loop
document.getElementById('leftover_vatu').addEventListener('input', function() {
    let vatu = parseFloat(this.value) || 0;
    let rate = 130; 
    document.getElementById('estimated-usd').innerText = (vatu / rate).toFixed(2);
