<?php
// varibals for result
$hashed_password = "";
$verification_result = "";

// Hashing
if (isset($_POST['hash_btn'])) {
    $plaintext = $_POST['password'];
    if (!empty($plaintext)) {
        $hashed_password = password_hash($plaintext,PASSWORD_BCRYPT);
    } else {
        $hashed_password = "Please enter a password first";
    }
}

// Verify
if (isset($_POST['verify_btn'])) {
    $plaintext = $_POST['password'];
    $stored_hash = $_POST['stored_hash']; 

    if (!empty($plaintext) && !empty($stored_hash)) {
        if (password_verify($plaintext, $stored_hash)) {
            $verification_result = "Match";
        } else {
            $verification_result = "No Match";
        }
        $hashed_password = $stored_hash; 
    } else {
        $verification_result = "Please hash the password first to check";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Password Hashing</title>
    <link rel="stylesheet" href="ass_2.css">
 
</head>
<body>

<div class="container">
    <h2>Password Hashing</h2>
    
    <form method="post" action="">
        <input type="text" name="password" placeholder="Enter your password" required>
        
        <input type="hidden" name="stored_hash" value="<?php echo $hashed_password; ?>">

        <div>
            <button type="submit" name="hash_btn" class="btn-hash">Hashing</button>
            <button type="submit" name="verify_btn" class="btn-verify">Verify</button>
        </div>
    </form>
    
    <?php if ($hashed_password): ?>
        <div class="result">
            <strong>Hash</strong><br>
            <code><?php echo $hashed_password; ?></code>
        </div>
    <?php endif; ?>

    <?php if ($verification_result): ?>
        <div class="result">
            <strong>the result</strong><br>
            <?php echo $verification_result; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>