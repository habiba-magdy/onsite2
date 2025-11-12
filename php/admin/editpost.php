<?php
require_once '../config/database.php';
include './includes/header.php';
include './includes/sidebar.php';

// Initialize variables
$message = '';
$message_type = '';

// Get post ID from URL
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch post data
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found!");
}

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
            $image = $post['image']; // Keep existing image by default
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
                
                // Delete old image if exists
                if ($post['image']) {
                    $old_image = "../uploads/" . $post['image'];
                    if (file_exists($old_image)) {
                        unlink($old_image);
                    }
                }
                
                // Upload new image
                $image = time() . '_' . $file_name;
                move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$image");
            }
            
            // Update database
            $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ?, 
                                 category_id = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $content, $image, $category_id, $status, $post_id]);
            
            $message = "Post updated successfully!";
            $message_type = "success";
            
            // Refresh post data
            $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
            $stmt->execute([$post_id]);
            $post = $stmt->fetch();
            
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
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">
                <i class="bi bi-file-text"></i> Edit Post
            </h1>
            <a href="posts.php" class="btn btn-secondary">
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

        <!-- Edit Post Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Blog Post
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Post Title *</label>
                        <input type="text" class="form-control" name="title" 
                               value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Content *</label>
                        <textarea class="form-control" name="content" rows="6" required><?php 
                            echo htmlspecialchars($post['content']); 
                        ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" name="category_id" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $category['id'] == $post['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="draft" <?php echo $post['status'] == 'draft' ? 'selected' : ''; ?>>
                                Draft
                            </option>
                            <option value="published" <?php echo $post['status'] == 'published' ? 'selected' : ''; ?>>
                                Published
                            </option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <?php if ($post['image']): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?php echo htmlspecialchars($post['image']); ?>" 
                                     alt="Current featured image" class="img-thumbnail" style="max-height: 200px">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <small class="text-muted">Max file size: 5MB. Allowed types: JPG, JPEG, PNG, GIF</small>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-save"></i> Update Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>