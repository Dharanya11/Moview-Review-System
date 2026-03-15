<?php
session_start();
include 'config.php';

echo "<h2>Database Check</h2>";

// Check if users table exists and has data
echo "<h3>Users in Database:</h3>";
$result = $conn->query("SELECT * FROM users");
if($result) {
    echo "<p>Query executed successfully</p>";
    if($result->num_rows > 0) {
        echo "<table border='1' style='background: white; color: black; padding: 10px;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th><th>Role</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['password'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test login with first user
        $first_user = $result->fetch_assoc();
        echo "<h3>Testing Login with First User:</h3>";
        echo "<p>Trying: " . $first_user['email'] . " / " . $first_user['password'] . "</p>";
        
        $test_sql = "SELECT * FROM users WHERE email='" . $first_user['email'] . "' AND password='" . $first_user['password'] . "'";
        echo "<p>SQL: " . $test_sql . "</p>";
        
        $test_result = $conn->query($test_sql);
        if($test_result && $test_result->num_rows > 0) {
            echo "<p style='color: green;'>✅ Login query works!</p>";
            $test_user = $test_result->fetch_assoc();
            echo "<pre>";
            print_r($test_user);
            echo "</pre>";
            
            // Test session storage
            $_SESSION['test_user'] = $test_user;
            echo "<p style='color: green;'>✅ Stored in session</p>";
            echo "<p>Session data: <pre>" . print_r($_SESSION, true) . "</pre></p>";
        } else {
            echo "<p style='color: red;'>❌ Login query failed!</p>";
        }
    } else {
        echo "<p style='color: red;'>No users found in database!</p>";
        echo "<p>You need to run the SQL file first to add users.</p>";
    }
} else {
    echo "<p style='color: red;'>Error querying users table: " . $conn->error . "</p>";
}

// Check current session
echo "<h3>Current Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?>
