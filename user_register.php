<?php

session_start();

if (isset($_SESSION['user_id'])) {

    header('Location: user_dashboard.php');

    exit();

}

// Include database connection

include 'db.php';

$error = '';

$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $phone = trim($_POST['phone'] ?? '');

    $password = $_POST['password'] ?? '';

    $confirm_password = $_POST['confirm_password'] ?? '';

    

    if (empty($name) || empty($email) || empty($password) || empty($phone)) {

        $error = 'All fields are required';

    } elseif ($password !== $confirm_password) {

        $error = 'Passwords do not match';

    } elseif (strlen($password) < 6) {

        $error = 'Password must be at least 6 characters long';

    } else {

        // Check if email already exists

        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");

        $check_stmt->bind_param("ss", $email, $phone);

        $check_stmt->execute();

        $check_result = $check_stmt->get_result();

        

        if ($check_result->num_rows > 0) {

            $error = 'Email or phone number already registered';

        } else {

            // Hash password

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            

            // Insert new user

            $insert_stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)");

            $insert_stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);

            

            if ($insert_stmt->execute()) {

                $success = 'Registration successful! You can now login.';

                // Clear form

                $name = $email = $phone = '';

            } else {

                $error = 'Registration failed. Please try again.';

            }

            $insert_stmt->close();

        }

        $check_stmt->close();

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Mavuno Organic Farm</title>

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

        .register-container {

            background: white;

            border-radius: 20px;

            box-shadow: 0 15px 35px rgba(0,0,0,0.1);

            padding: 40px;

            width: 100%;

            max-width: 400px;

        }

        .register-header {

            text-align: center;

            margin-bottom: 30px;

        }

        .register-header h1 {

            color: #2e7d32;

            margin-bottom: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

        }

        .register-header p {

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

        .register-btn {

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

        .register-btn:hover {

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

        .success {

            background: #e8f5e9;

            color: #2e7d32;

            padding: 10px;

            border-radius: 5px;

            margin-bottom: 20px;

            text-align: center;

        }

        .login-link {

            text-align: center;

            margin-top: 20px;

        }

        .login-link a {

            color: #4caf50;

            text-decoration: none;

            font-weight: 600;

        }

        .login-link a:hover {

            text-decoration: underline;

        }

    </style>

</head>

<body>

    <div class="register-container">

        <div class="register-header">

            <h1><i class="fas fa-leaf"></i> Mavuno Farm</h1>

            <p>Create your account</p>

        </div>

        

        <?php if (!empty($error)): ?>

            <div class="error"><?php echo $error; ?></div>

        <?php endif; ?>

        

        <?php if (!empty($success)): ?>

            <div class="success"><?php echo $success; ?></div>

        <?php endif; ?>

        

        <form method="POST" action="">

            <div class="form-group">

                <label for="name">Full Name</label>

                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>

            </div>

            

            <div class="form-group">

                <label for="email">Email</label>

                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>

            </div>

            <div class="form-group">

                <label for="phone">Phone Number</label>

                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>

            </div>

            

            <div class="form-group">

                <label for="password">Password</label>

                <input type="password" id="password" name="password" required>

            </div>

            

            <div class="form-group">

                <label for="confirm_password">Confirm Password</label>

                <input type="password" id="confirm_password" name="confirm_password" required>

            </div>

            

            <button type="submit" class="register-btn">

                <i class="fas fa-user-plus"></i> Register

            </button>

        </form>

        

        <div class="login-link">

            Already have an account? <a href="user_login.php">Login here</a>

        </div>

    </div>

</body>

</html>