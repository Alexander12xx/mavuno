<?php

session_start();

error_reporting(E_ALL);

ini_set('display_errors', 1);

include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'] ?? '';

    $new_password = $_POST['new_password'] ?? '';

    

    if (!empty($email) && !empty($new_password)) {

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        

        if ($user = $result->fetch_assoc()) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");

            $update_stmt->bind_param("ss", $hashed_password, $email);

            

            if ($update_stmt->execute()) {

                $message = "Password reset successfully! You can now login with your new password.";

            } else {

                $message = "Error resetting password: " . $update_stmt->error;

            }

            $update_stmt->close();

        } else {

            $message = "User not found with this email.";

        }

        $stmt->close();

    } else {

        $message = "Please fill in all fields.";

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password - Mavuno Farm</title>

    <style>

        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; }

        .form-group { margin-bottom: 15px; }

        label { display: block; margin-bottom: 5px; }

        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }

        button { background: #4caf50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }

        .message { padding: 10px; margin: 10px 0; border-radius: 4px; }

        .success { background: #d4edda; color: #155724; }

        .error { background: #f8d7da; color: #721c24; }

    </style>

</head>

<body>

    <h2>Reset User Password</h2>

    

    <?php if (!empty($message)): ?>

        <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">

            <?php echo $message; ?>

        </div>

    <?php endif; ?>

    

    <form method="POST">

        <div class="form-group">

            <label>Email:</label>

            <input type="email" name="email" required>

        </div>

        <div class="form-group">

            <label>New Password:</label>

            <input type="password" name="new_password" required>

        </div>

        <button type="submit">Reset Password</button>

    </form>

    

    <p><a href="user_login.php">Back to Login</a></p>

</body>

</html>