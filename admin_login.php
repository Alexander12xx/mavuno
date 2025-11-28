<?php

session_start();

include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);

    $password = trim($_POST['password']);

    

    if (empty($username) || empty($password)) {

        $error = 'Please enter both username and password.';

    } else {

        // Check admin credentials

        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            

            // For admin, we're using MD5 hash (as seen in your database)

            $hashed_input = md5($password);

            

            if ($hashed_input === $admin['password']) {

                // Login successful

                $_SESSION['admin_logged_in'] = true;

                $_SESSION['admin_id'] = $admin['id'];

                $_SESSION['admin_username'] = $admin['username'];

                

                // Redirect to admin panel

                header("Location: admin.php");

                exit();

            } else {

                $error = 'Invalid password.';

            }

        } else {

            $error = 'No admin found with this username.';

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - Mavuno Organic Farm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {

            background: linear-gradient(135deg, #2e7d32, #1b5e20);

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

        }

        .login-container {

            background: white;

            border-radius: 15px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.3);

            overflow: hidden;

            max-width: 400px;

            width: 100%;

        }

        .login-header {

            background: #2e7d32;

            color: white;

            padding: 30px 20px;

            text-align: center;

        }

        .login-body {

            padding: 30px;

        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="login-header">

            <h3><i class="fas fa-lock"></i> Admin Login</h3>

            <p class="mb-0">Mavuno Organic Farm</p>

        </div>

        <div class="login-body">

            <?php if ($error): ?>

                <div class="alert alert-danger"><?php echo $error; ?></div>

            <?php endif; ?>

            

            <form method="POST" action="">

                <div class="mb-3">

                    <label for="username" class="form-label">Username</label>

                    <input type="text" class="form-control" id="username" name="username" 

                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>

                </div>

                

                <div class="mb-3">

                    <label for="password" class="form-label">Password</label>

                    <input type="password" class="form-control" id="password" name="password" required>

                </div>

                

                <button type="submit" class="btn btn-success w-100">Login</button>

            </form>

            

            <div class="text-center mt-3">

                <a href="../index.php" class="text-muted">← Back to Home</a>

            </div>

        </div>

    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>