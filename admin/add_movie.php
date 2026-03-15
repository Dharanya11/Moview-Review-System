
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

if(isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    
    if(empty($title) || empty($desc)) {
        $error = "Please fill in all fields";
    } else {
        $title = $conn->real_escape_string($title);
        $desc = $conn->real_escape_string($desc);
        $poster = '';
        
        // Handle poster upload
        if(isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if(in_array($_FILES['poster']['type'], $allowed_types) && $_FILES['poster']['size'] <= $max_size) {
                $upload_dir = '../uploads/';
                if(!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);
                $file_name = time() . '_' . uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $file_name;
                
                if(move_uploaded_file($_FILES['poster']['tmp_name'], $upload_path)) {
                    $poster = $file_name;
                } else {
                    $error = "Failed to upload poster. Please try again.";
                }
            } else {
                $error = "Invalid file type or size. Please upload a JPG, PNG, or GIF image under 5MB.";
            }
        }
        
        if(empty($error)) {
            $sql = "INSERT INTO movies(title, description, poster) VALUES('$title', '$desc', '$poster')";
            
            if($conn->query($sql)) {
                $success = "Movie added successfully!";
            } else {
                $error = "Failed to add movie. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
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
                        <a class="nav-link" href="../index.php">View Site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container">
                    <h2 class="text-center mb-4">Add New Movie</h2>
                    
                    <?php if(!empty($success)): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="title" class="form-label">Movie Title</label>
                            <input type="text" class="form-control" name="title" id="title" placeholder="Enter movie title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter movie description" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="poster" class="form-label">Movie Poster (Optional)</label>
                            <input type="file" class="form-control" name="poster" id="poster" accept="image/*">
                            <div class="form-text">Upload JPG, PNG, or GIF image (max 5MB)</div>
                        </div>
                        
                        <div class="mb-3">
                            <div id="poster-preview" class="text-center"></div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" name="add" class="btn btn-primary">Add Movie</button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="dashboard.php" class="text-decoration-none">← Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('poster').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('poster-preview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" class="img-fluid rounded" style="max-height: 300px;">';
                }
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '';
            }
        });
    </script>
</body>
</html>
