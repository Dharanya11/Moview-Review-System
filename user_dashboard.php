<?php
session_start();
include 'config.php';
include 'includes/helpers.php';

// Check if user is logged in
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$success = '';
$error = '';

// Handle review deletion
if(isset($_GET['delete_review']) && is_numeric($_GET['delete_review'])) {
    $review_id = $_GET['delete_review'];
    
    // Verify the review belongs to the current user
    $check = $conn->query("SELECT id FROM reviews WHERE id = $review_id AND user_id = $user_id");
    if($check->num_rows > 0) {
        $conn->query("DELETE FROM reviews WHERE id = $review_id");
        header("Location: user_dashboard.php?deleted=success");
        exit;
    }
}

if(isset($_GET['deleted']) && $_GET['deleted'] == 'success') {
    $success = "Review deleted successfully!";
}

// Get user statistics
$total_reviews = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE user_id = $user_id")->fetch_assoc()['count'];
$avg_rating = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE user_id = $user_id")->fetch_assoc()['avg_rating'];
$avg_rating = $avg_rating ? round($avg_rating, 1) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Movie Review System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎬 Movie Review System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="user_dashboard.php">My Dashboard</a>
                    </li>
                    <?php if($_SESSION['user']['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/dashboard.php">Admin</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- User Profile Section -->
    <section class="py-5">
        <div class="container">
            <div class="user-profile">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h2 class="user-name"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></h2>
                <p class="user-email"><?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>
                <div class="d-flex gap-3 justify-content-center mt-3">
                    <span class="badge bg-primary">Member since <?php echo date('M Y', strtotime($_SESSION['user']['created_at'])); ?></span>
                    <?php if($_SESSION['user']['role'] == 'admin'): ?>
                        <span class="badge bg-danger">Administrator</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- User Statistics -->
            <div class="stats-grid">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stats-number"><?php echo $total_reviews; ?></div>
                    <div class="stats-label">Reviews Written</div>
                </div>
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stats-number"><?php echo $avg_rating; ?></div>
                    <div class="stats-label">Average Rating Given</div>
                </div>
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-film"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                        $movies_reviewed = $conn->query("SELECT COUNT(DISTINCT movie_id) as count FROM reviews WHERE user_id = $user_id")->fetch_assoc()['count'];
                        echo $movies_reviewed;
                        ?>
                    </div>
                    <div class="stats-label">Movies Reviewed</div>
                </div>
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                        $five_star = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE user_id = $user_id AND rating = 5")->fetch_assoc()['count'];
                        echo $five_star;
                        ?>
                    </div>
                    <div class="stats-label">5 Star Reviews</div>
                </div>
            </div>
        </div>
    </section>

    <!-- My Reviews Section -->
    <section class="review-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">My Reviews</h2>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" style="width: auto;" onchange="sortReviews(this.value)">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="rating">Highest Rated</option>
                        <option value="rating-low">Lowest Rated</option>
                    </select>
                </div>
            </div>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div id="reviews-container">
                <?php
                $reviews = $conn->query("SELECT r.*, m.title as movie_title, m.poster as movie_poster 
                                        FROM reviews r 
                                        LEFT JOIN movies m ON r.movie_id = m.id 
                                        WHERE r.user_id = $user_id 
                                        ORDER BY r.created_at DESC");
                
                if($reviews->num_rows > 0) {
                    while($row = $reviews->fetch_assoc()) {
                        $poster_image = $row['movie_poster'] ? 'uploads/' . $row['movie_poster'] : 'https://via.placeholder.com/100x150/141414/ffffff?text=No+Poster';
                        ?>
                        <div class="review-card" data-review-id="<?php echo $row['id']; ?>" data-rating="<?php echo $row['rating']; ?>" data-date="<?php echo $row['created_at']; ?>">
                            <div class="row">
                                <div class="col-md-3">
                                    <img src="<?php echo $poster_image; ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($row['movie_title']); ?>">
                                </div>
                                <div class="col-md-9">
                                    <div class="review-header">
                                        <div>
                                            <div class="review-author">
                                                <a href="movie.php?id=<?php echo $row['movie_id']; ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($row['movie_title']); ?>
                                                </a>
                                            </div>
                                            <div class="star-rating small mb-1">
                                                <?php
                                                for($i = 1; $i <= 5; $i++) {
                                                    if($i <= $row['rating']) {
                                                        echo '<i class="fas fa-star star filled"></i>';
                                                    } else {
                                                        echo '<i class="far fa-star star empty"></i>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="review-date">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo date('M j, Y', strtotime($row['created_at'])); ?>
                                            </div>
                                            <div class="btn-group btn-group-sm">
                                                <a href="movie.php?id=<?php echo $row['movie_id']; ?>#review-<?php echo $row['id']; ?>" class="btn btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="?delete_review=<?php echo $row['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this review?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="review-text"><?php echo htmlspecialchars($row['review']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="text-center text-muted py-5">';
                    echo '<i class="fas fa-comments fa-3x mb-3"></i>';
                    echo '<h4>No reviews yet</h4>';
                    echo '<p>Start reviewing movies to see them here!</p>';
                    echo '<a href="index.php" class="btn btn-primary mt-3">Browse Movies</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Recent Activity -->
    <section class="py-5">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Recent Activity</h2>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Your Rating Distribution</h5>
                            <?php
                            $rating_stats = [];
                            for($i = 1; $i <= 5; $i++) {
                                $count = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE user_id = $user_id AND rating = $i")->fetch_assoc()['count'];
                                $rating_stats[$i] = $count;
                            }
                            
                            foreach($rating_stats as $rating => $count) {
                                $percentage = $total_reviews > 0 ? round(($count / $total_reviews) * 100) : 0;
                                echo '<div class="mb-3">';
                                echo '<div class="d-flex justify-content-between mb-1">';
                                echo '<span>' . $rating . ' Star' . ($rating > 1 ? 's' : '') . '</span>';
                                echo '<span>' . $count . ' reviews</span>';
                                echo '</div>';
                                echo '<div class="progress" style="height: 8px;">';
                                echo '<div class="progress-bar bg-warning" style="width: ' . $percentage . '%"></div>';
                                echo '</div>';
                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Quick Stats</h5>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="stats-number"><?php echo round(($avg_rating / 5) * 100, 0); ?>%</div>
                                    <div class="stats-label">Rating Generosity</div>
                                </div>
                                <div class="col-6">
                                    <div class="stats-number">
                                        <?php 
                                        $this_month = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE user_id = $user_id AND MONTH(created_at) = MONTH(CURRENT_DATE)")->fetch_assoc()['count'];
                                        echo $this_month;
                                        ?>
                                    </div>
                                    <div class="stats-label">Reviews This Month</div>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                <p class="text-muted mb-2">Most Active Day</p>
                                <h5 class="text-white">
                                    <?php
                                    $day_stats = $conn->query("SELECT DAYNAME(created_at) as day, COUNT(*) as count 
                                                          FROM reviews 
                                                          WHERE user_id = $user_id 
                                                          GROUP BY DAYNAME(created_at) 
                                                          ORDER BY count DESC 
                                                          LIMIT 1")->fetch_assoc();
                                    echo $day_stats ? $day_stats['day'] : 'N/A';
                                    ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Sort reviews functionality
        function sortReviews(sortBy) {
            const container = document.getElementById('reviews-container');
            const reviews = Array.from(container.children).filter(child => child.classList.contains('review-card'));
            
            reviews.sort((a, b) => {
                switch(sortBy) {
                    case 'newest':
                        return new Date(b.dataset.date) - new Date(a.dataset.date);
                    case 'oldest':
                        return new Date(a.dataset.date) - new Date(b.dataset.date);
                    case 'rating':
                        return parseInt(b.dataset.rating) - parseInt(a.dataset.rating);
                    case 'rating-low':
                        return parseInt(a.dataset.rating) - parseInt(b.dataset.rating);
                    default:
                        return 0;
                }
            });
            
            reviews.forEach(review => container.appendChild(review));
        }
    </script>
</body>
</html>
