<?php
include("db.php");

$incoming_sender = isset($_POST['From']) ? trim($_POST['From']) : '';
$message_body    = isset($_POST['Body']) ? trim($_POST['Body']) : '';

if (empty($incoming_sender) || empty($message_body)) {
    exit("Error: Missing sender phone or voucher code payload.");
}

$clean_code   = mysqli_real_escape_string($conn, $message_body);
$clean_phone  = mysqli_real_escape_string($conn, $incoming_sender);
$exchange_rate = 130; 

$conn = mysqli_connect("localhost", "root", "", "music-hub");


if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}



// FIX: Use LIKE with wildcards (%) to bypass any accidental spaces in phpMyAdmin
$voucher_query = "SELECT * FROM vouchers WHERE code = '$clean_code' AND status = 'unused'";
$voucher_res   = mysqli_query($conn, $voucher_query);

if (mysqli_num_rows($voucher_res) > 0) {
    $voucher = mysqli_fetch_assoc($voucher_res);
    $vatu_amount = $voucher['vatu_amount'];
    $usd_converted = round($vatu_amount / $exchange_rate, 2);

    // Check user matching
   $user_query = "SELECT username FROM users WHERE TRIM(phone_number) LIKE '%$clean_phone%'";

    $user_res   = mysqli_query($conn, $user_query);

    // TEMPORARY DIAGNOSTIC BLOCK: Let's see what is actually inside your database!
if (mysqli_num_rows($user_res) == 0) {
    echo "<h3>🔍 System Diagnosis Profile Check:</h3>";
    echo "The script looked for phone number: <strong>'$clean_phone'</strong> but failed.<br><br>";
    echo "<strong>Here is a list of all phone numbers currently saved in your users table:</strong><br><hr>";
    
    $all_users = mysqli_query($conn, "SELECT username, phone_number FROM users");
    while($row = mysqli_fetch_assoc($all_users)) {
        echo "👤 Username: <strong>" . $row['username'] . "</strong> | Saved Phone Field: <strong>'" . $row['phone_number'] . "'</strong><br>";
    }
    echo "<hr><br>";
}

    
    if (mysqli_num_rows($user_res) > 0) {
        $user_data = mysqli_fetch_assoc($user_res);
        $username  = $user_data['username'];

        mysqli_begin_transaction($conn);
        try {
            mysqli_query($conn, "UPDATE vouchers SET status = 'used' WHERE id = " . $voucher['id']);
            mysqli_query($conn, "UPDATE users SET balance = balance + $usd_converted WHERE username = '$username'");
            mysqli_commit($conn);
            echo "<h2>🟢 SMS Success!</h2>";
            echo "Credited $$usd_converted USD to account username: <strong>$username</strong>.";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "Database Transaction Failed.";
        }
    } else {
        // Diagnostic Help
        echo "<h2>🔴 User Match Failed</h2>";
        echo "The code found voucher '$clean_code' but could not find any user with the phone number: <strong>$clean_phone</strong>.<br>";
        echo "Double check that your profile row in phpMyAdmin says exactly '$clean_phone' without spaces.";
    }
} else {
    // Diagnostic Help
    echo "<h2>🔴 Voucher Search Failed</h2>";
    echo "The database query could not find any unused row matching the code: <strong>$clean_code</strong>.<br><br>";
    echo "<strong>Troubleshooting Debug Steps:</strong><br>";
    echo "1. Go to phpMyAdmin -> vouchers table.<br>";
    echo "2. Make sure the code column says exactly: <code>VODAFONE200VT</code><br>";
    echo "3. Make sure the status column says exactly: <code>unused</code> (lowercase)";
}
?>
