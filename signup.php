<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require_once 'conf.php';

$signupMessage = "";

// Process signup form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Get form values safely
    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    // 2. Hash password
    $hashedPass = password_hash($pass, PASSWORD_BCRYPT);

    // 3. Generate verification token
    $token = bin2hex(random_bytes(16));

    try {
        // 4. Connect to DB with PDO
        $dsn = "mysql:host=127.0.0.1;port=3307;dbname=dol;charset=utf8mb4";
        $pdo = new PDO($dsn, "bbit", "faith123", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // 5. Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, token, verified) VALUES (?, ?, ?, ?, 0)");
        $stmt->execute([$name, $email, $hashedPass, $token]);

        // 6. Prepare verification email
        $verifyLink = $conf['site_url'] . "/verify.php?token=$token&email=" . urlencode($email);

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $conf['smtp_host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $conf['smtp_user'];
            $mail->Password   = $conf['smtp_pass'];
            $mail->SMTPSecure = $conf['smtp_secure']; 
            $mail->Port       = $conf['smtp_port'];

            $mail->setFrom($conf['smtp_user'], $conf['site_name']);
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = "Welcome to {$conf['site_name']}! Verify Your Account";
            $mail->Body    = "
                Hello $name,<br><br>
                Thanks for signing up at {$conf['site_name']}.<br>
                Please <a href='$verifyLink'>click here</a> to verify your account.<br><br>
                Regards,<br>
                Systems Admin
            ";

            $mail->send();
            $signupMessage = "<div style='background:#d4edda;color:#155724;border:1px solid #c3e6cb;
                               padding:12px;margin:15px auto;width:90%;max-width:500px;border-radius:5px;
                               text-align:center;'>
                                Signup successful! Please check your email to verify your account.
                              </div>";
        } catch (Exception $e) {
            $signupMessage = "<div style='background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;
                               padding:12px;margin:15px auto;width:90%;max-width:500px;border-radius:5px;
                               text-align:center;'>
                                Signup saved, but email could not be sent. Error: {$mail->ErrorInfo}
                              </div>";
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
?>

<!-- HTML Signup Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Signup - <?= htmlspecialchars($conf['site_name']) ?></title>
</head>
<body style="margin:0; font-family: Arial, sans-serif; background:#f4f6f9;">

    <!-- Navigation Bar -->
    <nav style="background: #212529; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center;">
        <!-- Logo / Site Name -->
        <div style="color: white; font-size: 20px; font-weight: bold;">
            <?= htmlspecialchars($conf['site_name']) ?>
        </div>

        <!-- Links -->
        <div style="display: flex; gap: 20px; align-items: center;">
            <a href="index.php" style="color: #fff; text-decoration: none;">Home</a>
            <a href="signup.php" style="color: #adb5bd; text-decoration: none;">Sign Up</a>
            <a href="login.php" style="color: #adb5bd; text-decoration: none;">Sign In</a>
        </div>

        <!-- Search -->
        <form method="get" action="search.php" style="margin: 0;">
            <input type="text" name="q" placeholder="Search" 
                style="padding: 6px 10px; border: none; border-radius: 5px;">
        </form>
    </nav>

    <!-- Signup Success/Error Message -->
    <?= $signupMessage ?>

    <!-- Signup Form -->
    <div style="width: 90%; max-width: 400px; margin: 40px auto; background: white; padding: 25px;
                border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="text-align:center; margin-bottom:20px;">Signup Form</h2>
        <form method="post" action="">
            <label style="font-weight:bold;">Name:</label><br>
            <input type="text" name="name" required 
                style="width:100%; padding:10px; margin:8px 0 16px; border:1px solid #ccc; border-radius:5px;"><br>

            <label style="font-weight:bold;">Email:</label><br>
            <input type="email" name="email" required 
                style="width:100%; padding:10px; margin:8px 0 16px; border:1px solid #ccc; border-radius:5px;"><br>

            <label style="font-weight:bold;">Password:</label><br>
            <input type="password" name="password" required 
                style="width:100%; padding:10px; margin:8px 0 16px; border:1px solid #ccc; border-radius:5px;"><br>

            <input type="submit" value="Sign Up" 
                style="width:100%; padding:12px; background:#007bff; color:white; font-weight:bold; 
                       border:none; border-radius:5px; cursor:pointer;">
        </form>
    </div>

</body>
</html>
