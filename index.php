<?php
session_start();
include 'config.php';

// Handle search
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_condition = '';

if(!empty($search_query)){
    $search_query = $conn->real_escape_string($search_query);
    $search_condition = "WHERE m.title LIKE '%$search_query%' OR m.description LIKE '%$search_query%'";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Movie Review System</title>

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
<a class="nav-link active" href="index.php">Home</a>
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


<!-- HERO -->

<section class="pt-5 mt-5 text-center">

<div class="container">

<h1 class="display-4">Discover Amazing Movies</h1>

<p class="lead">Read reviews and share your opinions</p>

<form method="GET" class="mt-4">

<input type="text" name="search" placeholder="Search movies..." 
value="<?php echo htmlspecialchars($search_query); ?>" 
class="form-control w-50 mx-auto">

</form>

</div>

</section>


<!-- TRENDING MOVIES -->

<section class="py-5">

<div class="container">

<h2 class="mb-4">

<?php echo !empty($search_query) ? "Search Results" : "Trending Movies"; ?>

</h2>

<div class="row">

<?php

$query = "SELECT m.*, 
AVG(r.rating) as avg_rating,
COUNT(r.id) as review_count

FROM movies m

LEFT JOIN reviews r ON m.id=r.movie_id

$search_condition

GROUP BY m.id

ORDER BY avg_rating DESC, review_count DESC

LIMIT 6";

$result = $conn->query($query);

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

$avg_rating = $row['avg_rating'] ? round($row['avg_rating'],1) : 0;

$poster = $row['poster'] ? "uploads/".$row['poster'] : "https://via.placeholder.com/300x450";

?>

<div class="col-md-4 mb-4">

<div class="card bg-secondary text-white">

<img src="<?php echo $poster ?>" class="card-img-top">

<div class="card-body">

<h4><?php echo htmlspecialchars($row['title']) ?></h4>

<p><?php echo htmlspecialchars($row['description']) ?></p>

<p>

⭐ Rating:
<?php echo $avg_rating ?>

</p>

<p>

<?php echo $row['review_count'] ?> Reviews

</p>

<a href="movie.php?id=<?php echo $row['id'] ?>" class="btn btn-danger">

View Reviews

</a>

</div>

</div>

</div>

<?php
}

}else{

echo "<p>No movies found</p>";

}
?>

</div>

</div>

</section>


<!-- FEATURES -->

<section class="py-5 bg-black">

<div class="container text-center">

<div class="row">

<div class="col-md-4">

<i class="fas fa-star fa-3x text-danger mb-3"></i>

<h4>Rate Movies</h4>

<p>Give ratings using 5-star system</p>

</div>

<div class="col-md-4">

<i class="fas fa-comments fa-3x text-danger mb-3"></i>

<h4>Write Reviews</h4>

<p>Share your thoughts about movies</p>

</div>

<div class="col-md-4">

<i class="fas fa-users fa-3x text-danger mb-3"></i>

<h4>Community</h4>

<p>Join movie lovers community</p>

</div>

</div>

</div>

</section>


<!-- FOOTER -->

<footer class="bg-black text-center py-3">

<p>© 2024 Movie Review System</p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>