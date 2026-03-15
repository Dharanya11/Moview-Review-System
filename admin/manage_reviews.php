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

// Handle review deletion
if(isset($_GET['delete_review']) && is_numeric($_GET['delete_review'])) {
    $review_id = $_GET['delete_review'];
    $conn->query("DELETE FROM reviews WHERE id = $review_id");
    header("Location: manage_reviews.php?deleted=success");
    exit;
}

if(isset($_GET['deleted']) && $_GET['deleted'] == 'success') {
    $success = "Review deleted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">🎬 Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_movie.php">Add Movie</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="manage_reviews.php">Manage Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">View Site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="admin-header">
        <div class="container">
            <h1 class="mb-0">Manage Reviews</h1>
            <p class="mb-0">View and manage all user reviews</p>
        </div>
    </div>

    <div class="container mt-4">
        <?php if(!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">All Reviews</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Movie</th>
                                <th>User</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT r.*, m.title as movie_title, u.name as user_name 
                                                  FROM reviews r 
                                                  LEFT JOIN movies m ON r.movie_id = m.id 
                                                  LEFT JOIN users u ON r.user_id = u.id 
                                                  ORDER BY r.created_at DESC");
                            
                            if($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td>
                                            <a href="../movie.php?id=<?php echo $row['movie_id']; ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars($row['movie_title']); ?>
                                            </a>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['user_name'] ?: 'Anonymous'); ?></td>
                                        <td>
                                            <div class="star-rating small">
                                                <?php
                                                for($i = 1; $i <= 5; $i++) {
                                                    if($i <= $row['rating']) {
                                                        echo '<i class="fas fa-star text-warning"></i>';
                                                    } else {
                                                        echo '<i class="far fa-star text-warning"></i>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <small><?php echo $row['rating']; ?>/5</small>
                                        </td>
                                        <td>
                                            <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                                                <?php echo htmlspecialchars($row['review']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="../movie.php?id=<?php echo $row['movie_id']; ?>#review-<?php echo $row['id']; ?>" class="btn btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="?delete_review=<?php echo $row['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this review?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr>';
                                echo '<td colspan="7" class="text-center">No reviews found.</td>';
                                echo '</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Reviews Summary -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Recent Reviews</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $recent = $conn->query("SELECT r.*, m.title as movie_title, u.name as user_name 
                                             FROM reviews r 
                                             LEFT JOIN movies m ON r.movie_id = m.id 
                                             LEFT JOIN users u ON r.user_id = u.id 
                                             ORDER BY r.created_at DESC LIMIT 5");
                        
                        if($recent->num_rows > 0) {
                            while($row = $recent->fetch_assoc()) {
                                echo '<div class="mb-3 pb-3 border-bottom">';
                                echo '<div class="d-flex justify-content-between">';
                                echo '<strong>' . htmlspecialchars($row['movie_title']) . '</strong>';
                                echo '<small class="text-muted">' . date('M j', strtotime($row['created_at'])) . '</small>';
                                echo '</div>';
                                echo '<div class="star-rating small mb-1">';
                                for($i = 1; $i <= 5; $i++) {
                                    if($i <= $row['rating']) {
                                        echo '<i class="fas fa-star text-warning"></i>';
                                    } else {
                                        echo '<i class="far fa-star text-warning"></i>';
                                    }
                                }
                                echo '</div>';
                                echo '<small>by ' . htmlspecialchars($row['user_name'] ?: 'Anonymous') . '</small>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p class="text-muted">No recent reviews.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Review Statistics</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $stats = $conn->query("SELECT 
                                                COUNT(*) as total_reviews,
                                                AVG(rating) as avg_rating,
                                                COUNT(CASE WHEN rating = 5 THEN 1 END) as five_star,
                                                COUNT(CASE WHEN rating >= 4 THEN 1 END) as four_plus_star
                                              FROM reviews")->fetch_assoc();
                        ?>
                        <div class="row text-center">
                            <div class="col-6">
                                <h4><?php echo $stats['total_reviews']; ?></h4>
                                <small class="text-muted">Total Reviews</small>
                            </div>
                            <div class="col-6">
                                <h4><?php echo round($stats['avg_rating'], 1); ?></h4>
                                <small class="text-muted">Avg Rating</small>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-2">
                            <small>5 Star Reviews</small>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-warning" style="width: <?php echo $stats['total_reviews'] ? ($stats['five_star'] / $stats['total_reviews'] * 100) : 0; ?>%"></div>
                            </div>
                            <small><?php echo $stats['five_star']; ?> reviews</small>
                        </div>
                        <div class="mb-2">
                            <small>4+ Star Reviews</small>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-success" style="width: <?php echo $stats['total_reviews'] ? ($stats['four_plus_star'] / $stats['total_reviews'] * 100) : 0; ?>%"></div>
                            </div>
                            <small><?php echo $stats['four_plus_star']; ?> reviews</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
