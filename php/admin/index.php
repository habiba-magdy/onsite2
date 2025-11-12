<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Get quick stats
$total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
?>
<style>
    main {
        background: linear-gradient(135deg, #f8fafc, #eef2f3);
        min-height: 100vh;
        padding-bottom: 50px;
    }

    .h2{
        background: linear-gradient(120deg, #007bff, #00b4d8);
        color: white;
        padding: 15px 25px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .table thead {
        background: linear-gradient(120deg, #6a11cb, #2575fc);
        color: white;
    }
    .table tbody tr:hover {
        background-color: #f1f5f9;
    }
</style>

<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background: linear-gradient(135deg, #e0eafc, #cfdef3);">
    <div class="py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">
                <i class="bi bi-speedometer2"></i> Dashboard Overview
            </h1>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <!-- Posts Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2" style="border-left: 5px solid #5c6bc0 !important;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                    Total Posts</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_posts; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-file-text fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categories Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2" style="border-left: 5px solid #81c784 !important;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                    Categories</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_categories; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-tags fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2" style="border-left: 5px solid #64b5f6 !important;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-info text-uppercase mb-1">Comments
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_comments; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-chat-dots fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Posts Table -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 fw-bold"><i class="bi bi-clock-history me-1"></i>Recent Posts</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered"style="background-color: #edf2fb;color: #495057;font-weight:600;text-transform: uppercase;" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT p.*, c.name as category_name 
                                               FROM posts p 
                                               LEFT JOIN categories c ON p.category_id = c.id 
                                               ORDER BY p.created_at DESC 
                                               LIMIT 5");
                            while ($row = $stmt->fetch()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                                echo "<td><span class='badge bg-" . ($row['status'] == 'published' ? 'success' : 'warning') . "'>" 
                                     . ucfirst($row['status']) . "</span></td>";
                                echo "<td>" . date('M j, Y', strtotime($row['created_at'])) . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>