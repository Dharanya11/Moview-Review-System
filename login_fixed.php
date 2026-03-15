<?php
// Start session with better error handling
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$error = '';

if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if(empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $email = $conn->real_escape_string($email);
        $password = $conn->real_escape_string($password);
        
        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = $conn->query($sql);
        
        if($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Clear any old session data
            session_unset();
            session_destroy();
            
            // Start fresh session
            session_start();
            
            // Store user data in session
            $_SESSION['user'] = $user;
            $_SESSION['logged_in'] = true;
            $_SESSION['login_time'] = time();
            
            // Debug: Show what we're storing
            error_log("Login successful: " . $user['name'] . " (" . $user['email'] . ")");
            
            if($user['role'] == "admin") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Invalid email or password";
            error_log("Login failed for: $email");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Movie Review System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">🎬 Movie Review System</a>
                <nav class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="register.php">Register</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="form-container">
                <h1 class="form-title">Welcome Back</h1>
                <p class="text-center mb-3">Sign in to your account to continue</p>
                
                <?php if(!empty($error)): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn">Sign In</button>
                </form>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="register.php" style="color: var(--primary-color);">Sign up</a></p>
                </div>
                
                <?php if(isset($_SESSION['user'])): ?>
                    <div class="alert alert-success mt-3">
                        <strong>Currently logged in as:</strong> <?php echo htmlspecialchars($_SESSION['user']['name']); ?><br>
                        <a href="logout.php">Logout</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
