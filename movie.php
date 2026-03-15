
<?php
include 'config.php';
include 'includes/helpers.php';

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
        $user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : 'NULL';
        
        $conn->query("INSERT INTO reviews(movie_id, user_id, review, rating, created_at) VALUES($id, $user_id, '$review', $rating, NOW())");
        header("Refresh:0");
    } else {
        $error = "Please provide both review text and rating";
    }
}

// Get movie statistics
$avg_rating = calculateAverageRating($id, $conn);
$total_reviews = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE movie_id = $id")->fetch_assoc()['count'];
$poster_image = $movie['poster'] ? 'uploads/' . $movie['poster'] : 'https://via.placeholder.com/1920x1080/141414/ffffff?text=No+Poster';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($movie['title']); ?> - Movie Review System</title>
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
                        <a class="nav-link" href="index.php">← Back to Movies</a>
                    </li>
                    <?php if(isset($_SESSION['user'])): ?>
                        <li class="nav-item">
                            <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
                        </li>
                        <?php if($_SESSION['user']['role'] == 'admin'): ?>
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

    <!-- Movie Hero Section -->
    <div class="movie-hero" style="background-image: url('<?php echo $poster_image; ?>');">
        <div class="movie-hero-overlay"></div>
        <div class="container">
            <div class="movie-hero-content">
                <div class="row">
                    <div class="col-lg-8">
                        <h1 class="movie-hero-title"><?php echo htmlspecialchars($movie['title']); ?></h1>
                        <div class="movie-hero-meta">
                            <div class="star-rating mb-2">
                                <?php
                                for($i = 1; $i <= 5; $i++) {
                                    if($i <= $avg_rating) {
                                        echo '<i class="fas fa-star star filled"></i>';
                                    } else {
                                        echo '<i class="far fa-star star empty"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <span class="text-white me-4"><strong><?php echo $avg_rating; ?></strong> / 5.0</span>
                            <span class="text-white"><i class="fas fa-comments"></i> <?php echo $total_reviews; ?> Reviews</span>
                        </div>
                        <p class="movie-hero-description"><?php echo htmlspecialchars($movie['description']); ?></p>
                        <div class="d-flex gap-3">
                            <a href="#reviews" class="btn btn-primary btn-lg">Read Reviews</a>
                            <?php if(isset($_SESSION['user'])): ?>
                                <a href="#add-review" class="btn btn-outline-light btn-lg">Write Review</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-outline-light btn-lg">Login to Review</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Movie Info Cards -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="<?php echo $poster_image; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h5>
                            <div class="star-rating mb-2">
                                <?php
                                for($i = 1; $i <= 5; $i++) {
                                    if($i <= $avg_rating) {
                                        echo '<i class="fas fa-star star filled"></i>';
                                    } else {
                                        echo '<i class="far fa-star star empty"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-danger">Rating: <?php echo $avg_rating; ?>/5</span>
                                <span class="badge bg-info"><?php echo $total_reviews; ?> Reviews</span>
                            </div>
                            <div class="text-muted small">
                                <p><strong>Released:</strong> <?php echo date('M j, Y', strtotime($movie['created_at'])); ?></p>
                                <p><strong>Genre:</strong> Drama</p>
                                <p><strong>Duration:</strong> 2h 30min</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title mb-4">About This Movie</h4>
                            <p class="card-text"><?php echo htmlspecialchars($movie['description']); ?></p>
                            
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="stats-number"><?php echo $avg_rating; ?></div>
                                        <div class="stats-label">Average Rating</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="stats-number"><?php echo $total_reviews; ?></div>
                                        <div class="stats-label">Total Reviews</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="stats-number">
                                            <?php 
                                            $five_star = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE movie_id = $id AND rating = 5")->fetch_assoc()['count'];
                                            $percentage = $total_reviews > 0 ? round(($five_star / $total_reviews) * 100) : 0;
                                            echo $percentage . '%';
                                            ?>
                                        </div>
                                        <div class="stats-label">5 Star Reviews</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Add Review Section -->
    <?php if(isset($_SESSION['user'])): ?>
        <section id="add-review" class="py-5 bg-dark">
            <div class="container">
                <div class="form-container">
                    <h2 class="form-title">Share Your Review</h2>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <div class="mb-4">
                            <label class="form-label">Your Rating</label>
                            <div class="star-rating-input">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" required>
                                    <label for="star<?php echo $i; ?>" class="star-label">
                                        <i class="far fa-star"></i>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="review" class="form-label">Your Review</label>
                            <textarea class="form-control" name="review" id="review" rows="5" placeholder="Share your thoughts about this movie..." required></textarea>
                        </div>
                        
                        <button type="submit" name="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane"></i> Submit Review
                        </button>
                    </form>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="py-5 bg-dark">
            <div class="container">
                <div class="text-center">
                    <h3 class="text-white mb-4">Want to share your review?</h3>
                    <p class="text-muted mb-4">Login or register to add your review and rating for this movie.</p>
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="login.php" class="btn btn-primary">Login</a>
                        <a href="register.php" class="btn btn-outline-light">Register</a>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Reviews Section -->
    <section id="reviews" class="review-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">User Reviews (<?php echo $total_reviews; ?>)</h2>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" style="width: auto;" onchange="sortReviews(this.value)">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="rating">Highest Rated</option>
                        <option value="rating-low">Lowest Rated</option>
                    </select>
                </div>
            </div>
            
            <div id="reviews-container">
                <?php
                $r = $conn->query("SELECT r.*, u.name as user_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.movie_id = $id ORDER BY r.created_at DESC");
                
                if($r->num_rows > 0) {
                    while($row = $r->fetch_assoc()) {
                        ?>
                        <div class="review-card" data-review-id="<?php echo $row['id']; ?>" data-rating="<?php echo $row['rating']; ?>" data-date="<?php echo $row['created_at']; ?>">
                            <div class="review-header">
                                <div>
                                    <div class="review-author">
                                        <i class="fas fa-user-circle me-2"></i>
                                        <?php echo htmlspecialchars($row['user_name'] ?: 'Anonymous'); ?>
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
                                <div class="review-date">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo date('M j, Y', strtotime($row['created_at'])); ?>
                                </div>
                            </div>
                            <p class="review-text"><?php echo htmlspecialchars($row['review']); ?></p>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="text-center text-muted py-5">';
                    echo '<i class="fas fa-comments fa-3x mb-3"></i>';
                    echo '<h4>No reviews yet</h4>';
                    echo '<p>Be the first to share your thoughts about this movie!</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Related Movies -->
    <section class="py-5">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Related Movies</h2>
                <a href="index.php" class="see-all-link">Browse All →</a>
            </div>
            
            <div class="movie-grid">
                <?php
                $related = $conn->query("SELECT m.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
                                        FROM movies m 
                                        LEFT JOIN reviews r ON m.id = r.movie_id 
                                        WHERE m.id != $id 
                                        GROUP BY m.id 
                                        ORDER BY RAND() 
                                        LIMIT 6");
                
                if($related->num_rows > 0) {
                    while($row = $related->fetch_assoc()) {
                        $avg_rating = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
                        $poster_image = $row['poster'] ? 'uploads/' . $row['poster'] : 'https://via.placeholder.com/300x450/141414/ffffff?text=No+Poster';
                        ?>
                        <div class="movie-card">
                            <div class="movie-poster-container">
                                <img src="<?php echo $poster_image; ?>" class="movie-poster" alt="<?php echo htmlspecialchars($row['title']); ?>">
                                <div class="movie-overlay">
                                    <div class="play-button">
                                        <i class="fas fa-play"></i>
                                    </div>
                                </div>
                                <?php if($avg_rating > 0): ?>
                                    <div class="rating-badge">
                                        <i class="fas fa-star"></i> <?php echo $avg_rating; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="movie-info">
                                <h3 class="movie-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                                <div class="movie-meta">
                                    <div class="star-rating">
                                        <?php
                                        for($i = 1; $i <= 5; $i++) {
                                            if($i <= $avg_rating) {
                                                echo '<i class="fas fa-star star filled"></i>';
                                            } else {
                                                echo '<i class="far fa-star star empty"></i>';
                                            }
                                        }
                                        ?>
                                    </div>
                                    <small class="text-muted"><?php echo $row['review_count']; ?> reviews</small>
                                </div>
                                <a href="movie.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm w-100">View Reviews</a>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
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

        // Star rating interaction
        document.querySelectorAll('.star-label').forEach(label => {
            label.addEventListener('click', function() {
                const rating = this.previousElementSibling.value;
                document.querySelectorAll('.star-label i').forEach((star, index) => {
                    if (index < rating) {
                        star.classList.remove('far');
                        star.classList.add('fas');
                    } else {
                        star.classList.remove('fas');
                        star.classList.add('far');
                    }
                });
            });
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

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 80; // Account for fixed navbar
                    const targetPosition = target.offsetTop - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
    
    <style>
        .star-rating-input {
            display: flex;
            gap: 10px;
            justify-content: center;
            font-size: 2rem;
        }
        
        .star-rating-input input[type="radio"] {
            display: none;
        }
        
        .star-label {
            cursor: pointer;
            color: #FFD700;
            transition: var(--transition-smooth);
        }
        
        .star-label:hover {
            transform: scale(1.2);
        }
        
        .star-rating.small {
            font-size: 0.9rem;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--netflix-red);
        }
        
        .stats-label {
            color: var(--netflix-light-gray);
            font-weight: 500;
        }
    </style>
</body>
</html>
