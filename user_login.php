<?php

// Start session at the very beginning

if (session_status() == PHP_SESSION_NONE) {

    session_start();

}

// Enable error reporting

error_reporting(E_ALL);

ini_set('display_errors', 1);

// Include database connection

include 'db.php';

$error = '';

// Check if user is already logged in

if (isLoggedIn()) {

    header('Location: user_dashboard.php');

    exit();

}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'] ?? '';

    $password = $_POST['password'] ?? '';

    

    if (!empty($email) && !empty($password)) {

        // Check user in database

        $stmt = $conn->prepare("SELECT id, fullname, email, password FROM users WHERE email = ?");

        if ($stmt) {

            $stmt->bind_param("s", $email);

            $stmt->execute();

            $result = $stmt->get_result();

            

            if ($user = $result->fetch_assoc()) {

                // Debug information

                error_log("Login attempt for: " . $email);

                error_log("Stored hash: " . $user['password']);

                

                // Verify password

                if (password_verify($password, $user['password'])) {

                    // Login successful

                    $_SESSION['user_id'] = $user['id'];

                    $_SESSION['user_name'] = $user['fullname'];

                    $_SESSION['user_email'] = $user['email'];

                    header('Location: user_dashboard.php');

                    exit();

                } else {

                    $error = 'Invalid email or password';

                }

            } else {

                $error = 'Invalid email or password';

            }

            $stmt->close();

        } else {

            $error = 'Database error. Please try again.';

        }

    } else {

        $error = 'Please fill in all fields';

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Mavuno Organic Farm</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        body {

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

        }

        .login-container {

            background: white;

            border-radius: 20px;

            box-shadow: 0 15px 35px rgba(0,0,0,0.1);

            padding: 40px;

            width: 100%;

            max-width: 400px;

        }

        .login-header {

            text-align: center;

            margin-bottom: 30px;

        }

        .login-header h1 {

            color: #2e7d32;

            margin-bottom: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

        }

        .login-header p {

            color: #666;

        }

        .form-group {

            margin-bottom: 20px;

        }

        .form-group label {

            display: block;

            margin-bottom: 5px;

            color: #333;

            font-weight: 600;

        }

        .form-group input {

            width: 100%;

            padding: 12px 15px;

            border: 2px solid #e0e0e0;

            border-radius: 10px;

            font-size: 16px;

            transition: all 0.3s ease;

        }

        .form-group input:focus {

            border-color: #4caf50;

            outline: none;

            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);

        }

        .login-btn {

            width: 100%;

            padding: 12px;

            background: linear-gradient(135deg, #4caf50, #2e7d32);

            color: white;

            border: none;

            border-radius: 10px;

            font-size: 16px;

            font-weight: 600;

            cursor: pointer;

            transition: all 0.3s ease;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

        }

        .login-btn:hover {

            transform: translateY(-2px);

            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);

        }

        .error {

            background: #ffebee;

            color: #c62828;

            padding: 10px;

            border-radius: 5px;

            margin-bottom: 20px;

            text-align: center;

        }

        .register-link {

            text-align: center;

            margin-top: 20px;

        }

        .register-link a {

            color: #4caf50;

            text-decoration: none;

            font-weight: 600;

        }

        .register-link a:hover {

            text-decoration: underline;

        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="login-header">

            <h1><i class="fas fa-leaf"></i> Mavuno Farm</h1>

            <p>Login to your account</p>

        </div>

        

        <?php if (!empty($error)): ?>

            <div class="error">

                <i class="fas fa-exclamation-circle"></i>

                <?php echo $error; ?>

            </div>

        <?php endif; ?>

        

        <form method="POST" action="">

            <div class="form-group">

                <label for="email">Email</label>

                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

            </div>

            

            <div class="form-group">

                <label for="password">Password</label>

                <input type="password" id="password" name="password" required>

            </div>

            

            <button type="submit" class="login-btn">

                <i class="fas fa-sign-in-alt"></i> Login

            </button>

        </form>

        

        <div class="register-link">

            Don't have an account? <a href="user_register.php">Register here</a>

        </div>

    </div>

</body>

</html>