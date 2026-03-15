
<?php
session_start();
include '../config.php';
include '../includes/helpers.php';

// Check if user is admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$success = '';
$error = '';

if(isset($_GET['deleted']) && $_GET['deleted'] == 'success') {
    $success = "Movie deleted successfully!";
}

// Get statistics
$total_movies = $conn->query("SELECT COUNT(*) as count FROM movies")->fetch_assoc()['count'];
$total_reviews = $conn->query("SELECT COUNT(*) as count FROM reviews")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$pending_reviews = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE rating = 0")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Movie Review System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <i class="fas fa-film me-2"></i> Admin Panel
            </div>
            <ul class="admin-nav">
                <li class="admin-nav-item">
                    <a href="dashboard.php" class="admin-nav-link active">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="add_movie.php" class="admin-nav-link">
                        <i class="fas fa-plus-circle me-2"></i> Add Movie
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="manage_movies.php" class="admin-nav-link">
                        <i class="fas fa-film me-2"></i> Manage Movies
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="manage_reviews.php" class="admin-nav-link">
                        <i class="fas fa-comments me-2"></i> Manage Reviews
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="manage_users.php" class="admin-nav-link">
                        <i class="fas fa-users me-2"></i> Manage Users
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="analytics.php" class="admin-nav-link">
                        <i class="fas fa-chart-bar me-2"></i> Analytics
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="../index.php" class="admin-nav-link">
                        <i class="fas fa-home me-2"></i> View Site
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="../logout.php" class="admin-nav-link">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <!-- Header -->
            <div class="admin-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-2">Admin Dashboard</h1>
                        <p class="mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</p>
                    </div>
                    <div class="text-end">
                        <div class="text-white-50">Last login</div>
                        <div><?php echo date('M j, Y g:i A'); ?></div>
                    </div>
                </div>
            </div>

            <?php if(!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-film"></i>
                    </div>
                    <div class="stats-number"><?php echo $total_movies; ?></div>
                    <div class="stats-label">Total Movies</div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <?php 
                            $recent_movies = $conn->query("SELECT COUNT(*) as count FROM movies WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetch_assoc()['count'];
                            echo '+ ' . $recent_movies . ' this month';
                            ?>
                        </small>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stats-number"><?php echo $total_reviews; ?></div>
                    <div class="stats-label">Total Reviews</div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <?php 
                            $recent_reviews = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetch_assoc()['count'];
                            echo '+ ' . $recent_reviews . ' this month';
                            ?>
                        </small>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-number"><?php echo $total_users; ?></div>
                    <div class="stats-label">Active Users</div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <?php 
                            $new_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) AND role = 'user'")->fetch_assoc()['count'];
                            echo '+ ' . $new_users . ' this month';
                            ?>
                        </small>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stats-number"><?php echo $pending_reviews; ?></div>
                    <div class="stats-label">Pending Reviews</div>
                    <div class="mt-2">
                        <small class="text-muted">Need attention</small>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Reviews</h5>
                            <a href="manage_reviews.php" class="btn btn-sm btn-outline-danger">View All</a>
                        </div>
                        <div class="card-body">
                            <?php
                            $recent_reviews = $conn->query("SELECT r.*, m.title as movie_title, u.name as user_name 
                                                         FROM reviews r 
                                                         LEFT JOIN movies m ON r.movie_id = m.id 
                                                         LEFT JOIN users u ON r.user_id = u.id 
                                                         ORDER BY r.created_at DESC 
                                                         LIMIT 5");
                            
                            if($recent_reviews->num_rows > 0) {
                                while($row = $recent_reviews->fetch_assoc()) {
                                    ?>
                                    <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                                        <div class="flex-shrink-0">
                                            <div class="star-rating small">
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
                                        <div class="flex-grow-1 ms-3">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($row['movie_title']); ?></h6>
                                                <small class="text-muted"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></small>
                                            </div>
                                            <p class="mb-1 text-muted small"><?php echo htmlspecialchars(substr($row['review'], 0, 100)) . '...'; ?></p>
                                            <small>by <?php echo htmlspecialchars($row['user_name'] ?: 'Anonymous'); ?></small>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<p class="text-muted text-center">No recent reviews found.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="add_movie.php" class="btn btn-danger">
                                    <i class="fas fa-plus me-2"></i> Add New Movie
                                </a>
                                <a href="manage_reviews.php" class="btn btn-outline-danger">
                                    <i class="fas fa-comments me-2"></i> Manage Reviews
                                </a>
                                <a href="manage_users.php" class="btn btn-outline-danger">
                                    <i class="fas fa-users me-2"></i> Manage Users
                                </a>
                                <a href="analytics.php" class="btn btn-outline-danger">
                                    <i class="fas fa-chart-bar me-2"></i> View Analytics
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="mb-0">System Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Database</span>
                                <span class="badge bg-success">Online</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Storage</span>
                                <span class="badge bg-success">Healthy</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Last Backup</span>
                                <span class="badge bg-warning">Today</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Movies Table -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Movies</h5>
                    <div class="d-flex gap-2">
                        <a href="add_movie.php" class="btn btn-sm btn-danger">
                            <i class="fas fa-plus"></i> Add Movie
                        </a>
                        <a href="manage_movies.php" class="btn btn-sm btn-outline-danger">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Poster</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Rating</th>
                                    <th>Reviews</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = $conn->query("SELECT m.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
                                                      FROM movies m 
                                                      LEFT JOIN reviews r ON m.id = r.movie_id 
                                                      GROUP BY m.id 
                                                      ORDER BY m.id DESC 
                                                      LIMIT 5");
                                
                                if($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        $avg_rating = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
                                        $poster_image = $row['poster'] ? '../uploads/' . $row['poster'] : 'https://via.placeholder.com/50x75/141414/ffffff?text=No+Poster';
                                        ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td>
                                                <img src="<?php echo $poster_image; ?>" alt="Poster" style="width: 50px; height: 75px; object-fit: cover;" class="rounded">
                                            </td>
                                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($row['description'], 0, 50)) . '...'; ?></td>
                                            <td>
                                                <div class="star-rating small">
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
                                                <small><?php echo $avg_rating; ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?php echo $row['review_count']; ?></span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="../movie.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="edit_movie.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="delete_movie.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this movie?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo '<tr>';
                                    echo '<td colspan="7" class="text-center">No movies found. <a href="add_movie.php">Add your first movie!</a></td>';
                                    echo '</tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
