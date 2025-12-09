<?php
// Start the session at the very beginning
session_start();

// --- TEMPORARY CONFIGURATION FOR TESTING ---
$TEMP_PASSWORD = 'newtest'; // <-- USE THIS PASSWORD: newtest
$WORKING_HASH = password_hash($TEMP_PASSWORD, PASSWORD_BCRYPT); 

$users = [
    'james' => $WORKING_HASH,
    'admin' => $WORKING_HASH,
];
// ------------------------------------------

// The exact hash displayed in the image (not used for verification)
$DISPLAY_HASH_PLACEHOLDER = '$2y$10$SkuQzyU9.g4iIQ.huijn08Gluk3HKAi7iCRKGBsflTX/.3QVSX5pZA';
 
$message = '';
$loggedIn = isset($_SESSION['user']);
$currentUser = $loggedIn ? $_SESSION['user'] : null;

// --- Handle Form Submissions ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        // --- LOGIN LOGIC ---
        $submittedUsername = isset($_POST['username']) ? trim($_POST['username']) : '';
        $submittedPassword = isset($_POST['password']) ? $_POST['password'] : '';

        // 1. CHECK IF ALREADY LOGGED IN (Allows button press to reach this point)
        if ($loggedIn) {
            // This replicates the behavior from image_b01313.png
            $message = "{$currentUser} is already logged in. Wait for him to logout to first";
            
        } elseif (!array_key_exists($submittedUsername, $users)) {
            // Invalid Username (image_afffd7.png)
            $message = "Invalid Username."; 
        } else {
            // Username is valid, check the password
            $storedHash = $users[$submittedUsername];
            if (password_verify($submittedPassword, $storedHash)) {
                // Successful Login
                $_SESSION['user'] = $submittedUsername;
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } else {
                $message = "Invalid Password.";
            }
        }
        
    } elseif (isset($_POST['logout'])) {
        // --- LOGOUT LOGIC ---
        session_unset();
        session_destroy();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
    <style>
        body { font-family: sans-serif; }
        input[type="text"], input[type="password"] { width: 250px; padding: 5px; margin-bottom: 10px; border: 1px solid black; }
        button { padding: 8px 15px; margin-right: 10px; margin-bottom: 10px; cursor: pointer; }
        p { margin: 5px 0; }
    </style>
</head>
<body>

<form method="post" action="index.php">
    Username <input type="text" name="username" value="<?php echo htmlspecialchars($submittedUsername ?? ''); ?>"><br>
    
    Password <input type="password" name="password"><br>
    
    <button type="submit" name="login">Login</button><br>
    
    <button type="submit" name="logout" <?php echo $loggedIn ? '' : 'disabled'; ?>>Logout</button>
</form>

<?php 
// --------------------------------------------------------
// --- Conditional Output (Below the form) ---
// --------------------------------------------------------

if ($message): 
    // This displays the error message: "james is already logged in. Wait for him to logout to first" 
    echo "<p>" . htmlspecialchars($message) . "</p>";

elseif ($loggedIn):
    // This displays the successful logged-in view (images af2e93.png, af3903.png)
?>
    <hr>
    <p>User logged in: **<?php echo htmlspecialchars($currentUser); ?>**</p>
    
    <br>
    <p>Password:</p>
    <p><?php echo ($currentUser == 'james' || $currentUser == 'ivan') ? $DISPLAY_HASH_PLACEHOLDER : 'Hashed password stored on server...'; ?></p>
    
<?php endif; ?>

</body>
</html>