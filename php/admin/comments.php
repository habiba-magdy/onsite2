<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Handle comment actions
$message = '';
$message_type = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $comment_id = (int)$_GET['id'];
    $action = $_GET['action'];

    try {
        switch ($action) {
            case 'approve':
                $stmt = $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?");
                $stmt->execute([$comment_id]);
                $message = "Comment approved successfully!";
                $message_type = "success";
                break;

            case 'reject':
                $stmt = $pdo->prepare("UPDATE comments SET status = 'rejected' WHERE id = ?");
                $stmt->execute([$comment_id]);
                $message = "Comment rejected successfully!";
                $message_type = "warning";
                break;

            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
                $stmt->execute([$comment_id]);
                $message = "Comment deleted successfully!";
                $message_type = "danger";
                break;
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
        $message_type = "danger";
    }
}

$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$pending_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn();
$approved_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'approved'")->fetchColumn();
$rejected_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'rejected'")->fetchColumn();

$stmt = $pdo->query("SELECT c.*, p.title as post_title 
                     FROM comments c 
                     LEFT JOIN posts p ON c.post_id = p.id 
                     ORDER BY c.created_at DESC");
$comments = $stmt->fetchAll();
?>
<style>
 main {
        background: linear-gradient(135deg, #f8fafc, #eef2f3);
        min-height: 100vh;
        padding-bottom: 50px;
    }

    .page-title {
        background: linear-gradient(120deg, #007bff, #00b4d8);
        color: white;
        padding: 15px 25px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .stat-card {
        border: none;
        border-radius: 16px;
        color: #fff;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        overflow: hidden;
        transition: all 0.3s ease;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(8px);
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        font-size: 2rem;
        opacity: 0.85;
    }
    .card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }
    .card-header {
        background: linear-gradient(120deg, #00b4d8, #007bff);
        color: #fff;
        border-radius: 18px 18px 0 0 !important;
        font-weight: bold;
    }
    table th {
        background: #f1f5f9;
    }
    table tr:hover {
        background-color: #f9fbff !important;
    }

    .btn-sm {
        border-radius: 8px;
    }
</style>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background: linear-gradient(135deg, #e0eafc, #cfdef3);">
        <div class="py-4">
            <!-- header-->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="page-title h3">
                    <i class="bi bi-chat-text"></i> Comments Management
                </h1>
            </div>

            <!--massage-->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show shadow-sm" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- card-->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card bg-primary p-4 text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3><?php echo $total_comments; ?></h3>
                                <p class="mb-0">Total Comments</p>
                            </div>
                            <i class="bi bi-chat-text stat-icon"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card bg-warning p-4 text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3><?php echo $pending_comments; ?></h3>
                                <p class="mb-0">Pending</p>
                            </div>
                            <i class="bi bi-clock stat-icon"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card bg-success p-4 text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3><?php echo $approved_comments; ?></h3>
                                <p class="mb-0">Approved</p>
                            </div>
                            <i class="bi bi-check-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card bg-danger p-4 text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3><?php echo $rejected_comments; ?></h3>
                                <p class="mb-0">Rejected</p>
                            </div>
                            <i class="bi bi-x-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- table-->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-list-check"></i> All Comments
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Author</th>
                                    <th>Comment</th>
                                    <th>Post</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($comments as $comment): ?>
                                    <tr>
                                        <td><?php echo $comment['id']; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($comment['name']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($comment['email']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($comment['comment']); ?></td>
                                        <td>
                                            <a href="../post.php?id=<?php echo $comment['post_id']; ?>" target="_blank" class="text-decoration-none">
                                                <?php echo htmlspecialchars($comment['post_title']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php
                                            $status_class = [
                                                'pending' => 'warning',
                                                'approved' => 'success',
                                                'rejected' => 'danger'
                                            ][$comment['status']];
                                            ?>
                                            <span class="badge bg-<?php echo $status_class; ?>">
                                                <?php echo ucfirst($comment['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></td>
                                        <td>
                                            <?php if ($comment['status'] != 'approved'): ?>
                                                <a href="comments.php?action=approve&id=<?php echo $comment['id']; ?>" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check2-circle"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($comment['status'] != 'rejected'): ?>
                                                <a href="comments.php?action=reject&id=<?php echo $comment['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-x-circle"></i>
                                                </a>
                                            <?php endif; ?>

                                            <a href="comments.php?action=delete&id=<?php echo $comment['id']; ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this comment?')">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>