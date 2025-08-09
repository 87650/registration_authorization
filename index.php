<?php
session_start();

// Initialize users array in session if not exists
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

// Process registration
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($password)) {
        $error = "All fields are required";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        // Check if username already exists
        $user_exists = false;
        foreach ($_SESSION['users'] as $user) {
            if ($user['username'] === $username) {
                $user_exists = true;
                break;
            }
        }
        
        if ($user_exists) {
            $error = "Username already exists";
        } else {
            // Add new user to session
            $_SESSION['users'][] = [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];
            $success = "Registration successful! You can now login.";
        }
    }
}

// Process login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "All fields are required";
    } else {
        // Check credentials
        $authenticated = false;
        foreach ($_SESSION['users'] as $user) {
            if ($user['username'] === $username && password_verify($password, $user['password'])) {
                // Store user info in session
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $username;
                $authenticated = true;
                break;
            }
        }
        
        if ($authenticated) {
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Invalid username or password";
        }
    }
}

// Logout
if (isset($_GET['logout'])) {
    unset($_SESSION['logged_in']);
    unset($_SESSION['username']);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Authentication</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 500px; 
            margin: 50px auto; 
            padding: 20px; 
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group { 
            margin-bottom: 15px; 
        }
        label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold;
        }
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button { 
            background: #4CAF50; 
            color: white; 
            padding: 12px 20px; 
            border: none; 
            border-radius: 4px;
            cursor: pointer; 
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        .error { 
            color: #d32f2f; 
            background: #ffebee;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0; 
        }
        .success { 
            color: #388e3c; 
            background: #e8f5e9;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0; 
        }
        .user-info { 
            background: #e3f2fd; 
            padding: 20px; 
            margin: 20px 0; 
            border-radius: 4px;
            text-align: center;
        }
        .logout-btn {
            background: #f44336;
            display: inline-block;
            padding: 10px 20px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            margin-top: 10px;
        }
        .logout-btn:hover {
            background: #d32f2f;
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-section {
            margin-bottom: 30px;
        }
        hr {
            border: 0;
            height: 1px;
            background: #eee;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (is_logged_in()): ?>
            <!-- Dashboard for logged-in users -->
            <div class="user-info">
                <h2>Welcome!</h2>
                <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
                <p>You are successfully logged in.</p>
                <a href="?logout" class="logout-btn">Logout</a>
            </div>
        <?php else: ?>
            <!-- Registration Form -->
            <div class="form-section">
                <h2>Register New Account</h2>
                <?php if (isset($error) && !isset($_POST['login'])): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if (isset($success)): ?>
                    <div class="success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="reg_username">Username:</label>
                        <input type="text" id="reg_username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_password">Password:</label>
                        <input type="password" id="reg_password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_confirm_password">Confirm Password:</label>
                        <input type="password" id="reg_confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="register">Register</button>
                </form>
            </div>
            
            <hr>
            
            <!-- Login Form -->
            <div class="form-section">
                <h2>Login to Your Account</h2>
                <?php if (isset($error) && isset($_POST['login'])): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="login_username">Username:</label>
                        <input type="text" id="login_username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="login_password">Password:</label>
                        <input type="password" id="login_password" name="password" required>
                    </div>
                    <button type="submit" name="login">Login</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

