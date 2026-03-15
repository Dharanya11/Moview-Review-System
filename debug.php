<?php
session_start();
include 'config.php';

// Simple test to check session and database state
echo "<h2>Debug Information</h2>";

// Check if user is logged in
if(isset($_SESSION['user'])) {
    echo "<h3>✅ User is logged in:</h3>";
    echo "<pre>";
    print_r($_SESSION['user']);
    echo "</pre>";
} else {
    echo "<h3>❌ No user logged in</h3>";
}

// Check database tables structure
echo "<h3>Database Tables:</h3>";

// Check users table
echo "<h4>Users Table:</h4>";
$result = $conn->query("DESCRIBE users");
if($result) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check reviews table
echo "<h4>Reviews Table:</h4>";
$result = $conn->query("DESCRIBE reviews");
if($result) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check current data
echo "<h3>Current Data:</h3>";

// Show users
echo "<h4>Users:</h4>";
$result = $conn->query("SELECT * FROM users");
if($result && $result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found</p>";
}

// Show movies
echo "<h4>Movies:</h4>";
$result = $conn->query("SELECT * FROM movies");
if($result && $result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Title</th><th>Poster</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['title'] . "</td>";
        echo "<td>" . ($row['poster'] ?: 'No poster') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No movies found</p>";
}

// Show reviews
echo "<h4>Reviews:</h4>";
$result = $conn->query("SELECT * FROM reviews");
if($result && $result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Movie ID</th><th>User ID</th><th>Rating</th><th>Review</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['movie_id'] . "</td>";
        echo "<td>" . ($row['user_id'] ?: 'NULL') . "</td>";
        echo "<td>" . $row['rating'] . "</td>";
        echo "<td>" . substr($row['review'], 0, 50) . "...</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No reviews found</p>";
}
?>
