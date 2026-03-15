<?php
session_start();
include 'config.php';

// Test login functionality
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
            
            // Debug: Show what we're storing in session
            echo "<h3>Debug: User data found</h3>";
            echo "<pre>";
            print_r($user);
            echo "</pre>";
            
            $_SESSION['user'] = $user;
            
            // Debug: Show what's in session after storing
            echo "<h3>Debug: Session after login</h3>";
            echo "<pre>";
            print_r($_SESSION);
            echo "</pre>";
            
            if($user['role'] == "admin") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Invalid email or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Test - Movie Review System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">Login Test</h2>
                        
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" id="password" required>
                            </div>
                            
                            <button type="submit" name="login" class="btn btn-primary">Login</button>
                        </form>
                        
                        <hr>
                        
                        <h4>Quick Test Users:</h4>
                        <ul>
                            <li>john@example.com / password123</li>
                            <li>jane@example.com / password123</li>
                            <li>mike@example.com / password123</li>
                        </ul>
                        
                        <h4>Admin:</h4>
                        <ul>
                            <li>admin@gmail.com / admin</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
