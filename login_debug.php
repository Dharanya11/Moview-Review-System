<?php
include 'config.php';

echo "<h2>Login Debug Test</h2>";

// Test 1: Check if users table exists and has data
echo "<h3>Step 1: Check Users Table</h3>";
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if($result) {
    $count = $result->fetch_assoc()['count'];
    echo "<p>Users in database: <strong>$count</strong></p>";
    
    if($count == 0) {
        echo "<p style='color: red;'>❌ No users found! You need to add users first.</p>";
    } else {
        echo "<p style='color: green;'>✅ Users found in database</p>";
        
        // Show all users
        $result = $conn->query("SELECT id, name, email, password FROM users");
        echo "<table border='1' style='background: white; color: black; padding: 10px; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['password'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p style='color: red;'>❌ Error checking users: " . $conn->error . "</p>";
}

// Test 2: Try exact login query
echo "<h3>Step 2: Test Login Query</h3>";

$test_email = 'john@example.com';
$test_password = 'password123';

echo "<p>Testing login with: $test_email / $test_password</p>";

$sql = "SELECT * FROM users WHERE email='$test_email' AND password='$test_password'";
echo "<p>SQL Query: $sql</p>";

$result = $conn->query($sql);
if($result) {
    echo "<p>Query executed successfully</p>";
    if($result->num_rows > 0) {
        echo "<p style='color: green;'>✅ Login successful! Found " . $result->num_rows . " user(s)</p>";
        
        $user = $result->fetch_assoc();
        echo "<h4>User Data Found:</h4>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";
        
        // Test session storage
        session_start();
        $_SESSION['user'] = $user;
        echo "<p style='color: green;'>✅ Stored in session</p>";
        echo "<h4>Session Data:</h4>";
        echo "<pre>";
        print_r($_SESSION);
        echo "</pre>";
        
    } else {
        echo "<p style='color: red;'>❌ Login failed! No users found with those credentials.</p>";
        
        // Check if user exists with different password
        $check_user = $conn->query("SELECT * FROM users WHERE email='$test_email'");
        if($check_user && $check_user->num_rows > 0) {
            echo "<p style='color: orange;'>⚠️ User exists but password is wrong</p>";
            $user_data = $check_user->fetch_assoc();
            echo "<p>Expected password: '" . $user_data['password'] . "'</p>";
            echo "<p>You tried: '$test_password'</p>";
        } else {
            echo "<p style='color: red;'>❌ User with email '$test_email' does not exist</p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ SQL Error: " . $conn->error . "</p>";
}

// Test 3: Check session configuration
echo "<h3>Step 3: Session Configuration</h3>";
echo "<p>Session save path: " . session_save_path() . "</p>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session status: " . session_status() . "</p>";
?>

<p><a href="login.php">Try Actual Login</a></p>
<style>
body { font-family: Arial; padding: 20px; }
table { border-collapse: collapse; width: 100%; }
th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
th { background-color: #f2f2f2; }
pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
</style>
