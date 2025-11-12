<?php
require_once '../config/database.php';
include './includes/header.php';
include './includes/sidebar.php';

// Initialize variables
$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    
    // Validate input
    if (empty($title) || empty($content) || empty($category_id)) {
        $message = "Please fill in all required fields!";
        $message_type = "danger";
    } else {
        try {
            // Handle image upload
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $file_name = $_FILES['image']['name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                if (!in_array($file_ext, $allowed)) {
                    throw new Exception('Only JPG, JPEG, PNG & GIF files are allowed.');
                }
                
                if ($_FILES['image']['size'] > 5000000) { // 5MB max
                    throw new Exception('File size must be less than 5MB.');
                }
                
                // Generate unique filename
                $image = time() . '_' . $file_name;
                move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$image");
            }
            
            // Save to database
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, category_id, status) 
                                 VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $content, $image, $category_id, $status]);
            
            $message = "Post added successfully!";
            $message_type = "success";
            
            // Redirect to posts list
            header("Location: posts.php");
            exit();
            
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}

// Get categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background: linear-gradient(135deg, #e0eafc, #cfdef3);">
    <div class="py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">
                <i class="bi bi-file-text"></i> Add New Post
            </h1>
            <a href="posts.php" class="btn btn-info fw-bold">
                <i class="bi bi-arrow-left"></i> Back to Posts
            </a>
        </div>

        <!-- Success/Error Messages -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Add New Post Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="bi bi-plus-circle"></i> Create New Blog Post
                </h5>
            </div>
            <div class="card-body fw-bold">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Post Title *</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Content *</label>
                        <textarea class="form-control" name="content" rows="6" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <small class="text-muted">Max file size: 5MB. Allowed types: JPG, JPEG, PNG, GIF</small>
                    </div>
                    
                    <button type="submit" class="btn btn-info w-100">
                        <i class="bi bi-plus-circle"></i> Create Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>