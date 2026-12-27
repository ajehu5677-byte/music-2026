<?php
session_start();
include('db.php');

// Security check: Force user to login before viewing the shop
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Fetch user data from your local database to display the live balance
$res = mysqli_query($conn, "SELECT balance, profile_pic FROM users WHERE username='$user'");
$userData = mysqli_fetch_assoc($res);
$currentBalance = isset($userData['balance']) ? $userData['balance'] : '0.00';
$profilePic = isset($userData['profile_pic']) ? $userData['profile_pic'] : 'photo9.jpg';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MusicHub | Virtual Store</title>
    <style>
        body { background: #000; color: #00ff41; font-family: monospace; padding: 20px; }
        .nav-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #00ff41; padding-bottom: 10px; margin-bottom: 30px; }
        .nav-links a { color: #00ff41; text-decoration: none; margin-right: 20px; font-weight: bold; }
        .nav-links a:hover { text-decoration: underline; }
        
        .shop-container { display: flex; gap: 40px; justify-content: center; flex-wrap: wrap; }
        .wallet-box { border: 2px dashed #00ff41; padding: 20px; width: 300px; text-align: center; margin-bottom: 20px; }
        .store-machine { border: 2px solid #00ff41; padding: 20px; width: 450px; background: #111; box-shadow: 0 0 15px #00ff41; }
        
        .product-card { border: 1px solid #00ff41; padding: 15px; margin: 15px 0; display: flex; justify-content: space-between; align-items: center; }
        .buy-btn { background: #00ff41; color: #000; border: none; padding: 8px 15px; font-weight: bold; cursor: pointer; }
        .buy-btn:hover { background: #fff; }
    </style>
</head>
<body>

    <!-- TOP NAVIGATION BAR -->
    <div class="nav-bar">
        <div class="nav-links">
            <a href="index.php">🎵 HOME (MUSIC PLAYER)</a>
            <a href="shop.php" style="color: #fff;">🛒 VIRTUAL STORE</a>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span>Logged in as: <strong><?php echo $user; ?></strong></span>
            <img src="img/<?php echo $profilePic; ?>" style="width: 40px; height: 40px; border-radius: 50%; border: 1px solid #00ff41;">
        </div>
    </div>

    <!-- MAIN SHOP CONTENT AREA -->
    <div class="shop-container">
        
        <!-- LEFT COLUMN: WALLET INTERFACE -->
        <div>
            <div class="wallet-box">
                <h3>WEB MONEY BRIDGE</h3>
                <p>Total Balance:</p>
                <h2><span id="total-balance"><?php echo $currentBalance; ?></span> VT</h2>
            </div>
        </div>

        <!-- RIGHT COLUMN: SHOPPING MACHINE -->
        <div class="store-machine">
            <h2>VIRTUAL STORE MACHINE</h2>
            <p>Select an option to purchase:</p>
            
            <div class="product-card">
                <div>
                    <strong>Amazon Card $5</strong>
                    <div style="color: #888;">Price: 650 VT</div>
                </div>
                <button class="buy-btn" onclick="buyProduct('Amazon $5', 650)">BUY</button>
            </div>

            <div class="product-card">
                <div>
                    <strong>Netflix Card $10</strong>
                    <div style="color: #888;">Price: 1300 VT</div>
                </div>
                <button class="buy-btn" onclick="buyProduct('Netflix $10', 1300)">BUY</button>
            </div>
        </div>

    </div>

    <!-- AUTOMATIC SUBTRACTION JAVASCRIPT -->
    <script>
    function buyProduct(productName, productPrice) {
        const balanceElement = document.getElementById('total-balance');
        if (balanceElement) {
            let currentBalance = parseFloat(balanceElement.innerText);
            
            if (currentBalance >= productPrice) {
                let newBalance = currentBalance - productPrice;
                balanceElement.innerText = newBalance.toFixed(2);
                
                alert("SUCCESS! You bought " + productName + ".\n" + productPrice + " VT deducted automatically.");
            } else {
                alert("Insufficient funds to buy " + productName);
            }
        }
    }
    </script>

</body>
</html>
