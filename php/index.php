<?php
require_once 'config/database.php';

// Fetch published posts with their categories
$stmt = $pdo->query("SELECT p.*, c.name as category_name 
                     FROM posts p 
                     LEFT JOIN categories c ON p.category_id = c.id 
                     WHERE p.status = 'published' 
                     ORDER BY p.created_at DESC");
$posts = $stmt->fetchAll();

// Get categories for sidebar
$categories = $pdo->query("SELECT c.*, COUNT(p.id) as post_count 
                          FROM categories c 
                          LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'published'
                          GROUP BY c.id 
                          ORDER BY c.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand text-warning" href="index.php">My Blog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/index.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <!-- Blog Entries Column -->
            <div class="col-md-8 fw-bold">
                <h1 class="mb-4">Latest Posts</h1>
                
                <?php foreach ($posts as $post): ?>
                    <div class="card mb-4">
                        <?php if ($post['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($post['title']); ?>">
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h2 class="card-title h4">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </h2>
                            
                            <div class="text-muted mb-2">
                                <i class="bi bi-calendar"></i> 
                                <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                                &nbsp;|&nbsp;
                                <i class="bi bi-folder"></i> 
                                <?php echo htmlspecialchars($post['category_name']); ?>
                                &nbsp;|&nbsp;
                                <i class="bi bi-eye"></i> 
                                <?php echo $post['views']; ?> views
                            </div>
                            
                            <p class="card-text">
                                <?php 
                                $content = strip_tags($post['content']);
                                echo strlen($content) > 200 ? substr($content, 0, 200) . '...' : $content;
                                ?>
                            </p>
                            
                            <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-info">
                                Read More <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Categories Widget -->
                <div class="card mb-4">
                    <div class="card-header">Categories</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($categories as $category): ?>
                                        <li>
                                            <a href="index.php?category=<?php echo $category['id']; ?>" 
                                               class="text-decoration-none">
                                                <?php echo htmlspecialchars($category['name']); ?>
                                                <span class="badge bg-secondary float-end">
                                                    <?php echo $category['post_count']; ?>
                                                </span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-warning text-center py-3 mt-5">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> My Blog</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>