<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require_once 'conf.php';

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
            echo "Signup successful! Please check your email to verify your account.";
        } catch (Exception $e) {
            echo "Signup saved, but email could not be sent. Error: {$mail->ErrorInfo}";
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
<body>
    <h2>Signup Form</h2>
    <form method="post" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Sign Up">
    </form>
</body>
</html>
