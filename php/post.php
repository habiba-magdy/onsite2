<?php
require_once 'config/database.php';

// Get post ID and validate
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get post with category
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                       FROM posts p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.id = ? AND p.status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found!");
}

// Increment view count
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);
    
    if ($name && $email && $comment) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$post_id, $name, $email, $comment]);
        header("Location: post.php?id=$post_id#comments");
        exit();
    }
}

// Get approved comments
$comments = $pdo->prepare("SELECT * FROM comments 
                          WHERE post_id = ? AND status = 'approved' 
                          ORDER BY created_at DESC");
$comments->execute([$post_id]);
$comments = $comments->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?></title>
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Post Content -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Post -->
                <article>
                    <h1 class="mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>
                    
                    <div class="text-muted mb-4">
                        <i class="bi bi-calendar"></i> 
                        <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                        &nbsp;|&nbsp;
                        <i class="bi bi-folder"></i> 
                        <?php echo htmlspecialchars($post['category_name']); ?>
                        &nbsp;|&nbsp;
                        <i class="bi bi-eye"></i> 
                        <?php echo $post['views']; ?> views
                    </div>

                    <?php if ($post['image']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" 
                             alt="<?php echo htmlspecialchars($post['title']); ?>" 
                             class="img-fluid mb-4 rounded">
                    <?php endif; ?>

                    <div class="post-content mb-4">
                        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                    </div>

                    <hr class="my-4">
                </article>

                <!-- Comments Section -->
                <section id="comments" class="mt-5">
                    <h3>Comments (<?php echo count($comments); ?>)</h3>
                    
                    <!-- Comment Form -->
                    <div class="card mb-4 fw-bold">
                        <div class="card-body">
                            <form method="POST" class="mb-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name *</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email *</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Comment *</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-info">Post Comment</button>
                            </form>
                        </div>
                    </div>

                    <!-- Comments List -->
                    <?php foreach ($comments as $comment): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="card-subtitle mb-2 text-muted">
                                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($comment['name']); ?>
                                    </h6>
                                    <small class="text-muted">
                                        <?php echo date('M j, Y g:i A', strtotime($comment['created_at'])); ?>
                                    </small>
                                </div>
                                <p class="card-text">
                                    <?php echo nl2br(htmlspecialchars($comment['comment'])); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </section>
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