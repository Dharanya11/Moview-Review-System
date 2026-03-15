<?php
session_start();
include 'config.php';

$id = $_GET['id'];

if(!is_numeric($id)) {
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM movies WHERE id=$id");
if($result->num_rows == 0) {
    header("Location: index.php");
    exit;
}
$movie = $result->fetch_assoc();

// Handle review submission
if(isset($_POST['submit'])) {
    $review = trim($_POST['review']);
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    
    if(!empty($review) && $rating >= 1 && $rating <= 5) {
        $review = $conn->real_escape_string($review);
        $user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : 1;
        
        $conn->query("INSERT INTO reviews(movie_id, user_id, review, rating, created_at) VALUES($id, $user_id, '$review', $rating, NOW())");
        header("Refresh:0");
    } else {
        $error = "Please provide both review text and rating";
    }
}

// Get movie statistics
$avg_rating = 0;
$total_reviews = 0;
$rating_result = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE movie_id = $id");
if($rating_result && $rating_result->num_rows > 0) {
    $stats = $rating_result->fetch_assoc();
    $avg_rating = $stats['avg_rating'] ? round($stats['avg_rating'], 1) : 0;
    $total_reviews = $stats['count'];
}

$poster_image = $movie['poster'] ? 'uploads/' . $movie['poster'] : 'https://via.placeholder.com/300x450';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($movie['title']); ?> - Movie Review System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-dark text-white">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-black fixed-top">
<div class="container">
<a class="navbar-brand" href="index.php">🎬 Movie Review System</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav ms-auto">
<li class="nav-item">
<a class="nav-link" href="index.php">← Back to Movies</a>
</li>
<?php if(isset($_SESSION['user'])): ?>
<li class="nav-item">
<span class="navbar-text me-3">
Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>
</span>
</li>
<?php if($_SESSION['user']['role']=="admin"): ?>
<li class="nav-item">
<a class="nav-link" href="admin/dashboard.php">Admin</a>
</li>
<?php endif; ?>
<li class="nav-item">
<a class="nav-link" href="user_dashboard.php">My Dashboard</a>
</li>
<li class="nav-item">
<a class="nav-link" href="logout.php">Logout</a>
</li>
<?php else: ?>
<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>
<li class="nav-item">
<a class="nav-link" href="register.php">Register</a>
</li>
<?php endif; ?>
</ul>
</div>
</div>
</nav>

<!-- MOVIE DETAILS -->
<section class="pt-5 mt-5">
<div class="container">
<div class="row">
<div class="col-md-4">
<img src="<?php echo $poster_image; ?>" class="img-fluid rounded mb-3" alt="<?php echo htmlspecialchars($movie['title']); ?>">
<h3><?php echo htmlspecialchars($movie['title']); ?></h3>
<p class="text-warning">
⭐ <?php echo $avg_rating; ?>/5.0 (<?php echo $total_reviews; ?> reviews)
</p>
</div>
<div class="col-md-8">
<h1><?php echo htmlspecialchars($movie['title']); ?></h1>
<p><?php echo htmlspecialchars($movie['description']); ?></p>

<!-- ADD REVIEW -->
<?php if(isset($_SESSION['user'])): ?>
<div class="card bg-secondary mt-4">
<div class="card-body">
<h4>Add Your Review</h4>
<?php if(isset($error)): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>
<form method="post">
<div class="mb-3">
<label>Your Rating</label>
<select name="rating" class="form-control" required>
<option value="">Select Rating</option>
<option value="5">⭐⭐⭐⭐⭐ 5 Stars</option>
<option value="4">⭐⭐⭐⭐ 4 Stars</option>
<option value="3">⭐⭐⭐ 3 Stars</option>
<option value="2">⭐⭐ 2 Stars</option>
<option value="1">⭐ 1 Star</option>
</select>
</div>
<div class="mb-3">
<label>Your Review</label>
<textarea name="review" class="form-control" rows="4" placeholder="Share your thoughts..." required></textarea>
</div>
<button type="submit" name="submit" class="btn btn-danger">Submit Review</button>
</form>
</div>
</div>
<?php else: ?>
<div class="card bg-secondary mt-4">
<div class="card-body text-center">
<h4>Add Your Review</h4>
<p>Please <a href="login.php">login</a> or <a href="register.php">register</a> to add a review.</p>
</div>
</div>
<?php endif; ?>

<!-- REVIEWS -->
<div class="card bg-secondary mt-4">
<div class="card-body">
<h4>User Reviews (<?php echo $total_reviews; ?>)</h4>
<?php
$reviews = $conn->query("SELECT r.*, u.name as user_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.movie_id = $id ORDER BY r.created_at DESC");
if($reviews && $reviews->num_rows > 0) {
while($row = $reviews->fetch_assoc()) {
?>
<div class="border-bottom pb-3 mb-3">
<div class="d-flex justify-content-between">
<h6><?php echo htmlspecialchars($row['user_name'] ?: 'Anonymous'); ?></h6>
<small class="text-warning">
<?php echo str_repeat('⭐', $row['rating']); ?> <?php echo $row['rating']; ?>/5
</small>
</div>
<p><?php echo htmlspecialchars($row['review']); ?></p>
<small class="text-muted"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></small>
</div>
<?php
}
} else {
echo "<p>No reviews yet. Be the first to share your thoughts!</p>";
}
?>
</div>
</div>
</div>
</div>
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
