<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Initialize variables
$message = '';
$message_type = '';

// Handle Add Category
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if (empty($name)) {
        $message = "Category name is required!";
        $message_type = "danger";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);
            $message = "Category added successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry error
                $message = "A category with this name already exists!";
                $message_type = "danger";
            } else {
                $message = "Error adding category: " . $e->getMessage();
                $message_type = "danger";
            }
        }
    }
}

// Handle Delete Category
if (isset($_GET['del_id'])) {
    $del_id = $_GET['del_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$del_id]);
        $message = "Category deleted successfully!";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Error deleting category: " . $e->getMessage();
        $message_type = "danger";
    }
}

// Handle Update Category
if (isset($_POST['update_category'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $edit_id = $_GET['edit_id'];

    if (empty($name)) {
        $message = "Category name is required!";
        $message_type = "danger";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $description, $edit_id]);
            $message = "Category updated successfully!";
            $message_type = "success";
            header("Location: categories.php");
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "A category with this name already exists!";
                $message_type = "danger";
            } else {
                $message = "Error updating category: " . $e->getMessage();
                $message_type = "danger";
            }
        }
    }
}

// Get category for editing if edit_id is set
$edit_category = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}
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
</style>
<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background: linear-gradient(135deg, #e0eafc, #cfdef3);">
    <div class="py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2 ">
                <i class="bi bi-tags"></i> Categories Management
            </h1>
        </div>

        <!-- Success/Error Messages -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Category Form -->
        <div class="card mb-4">
            <div class="card-header fw-bold">
                <h5 class="card-title mb-0"><?php echo $edit_category ? 'Edit' : 'Add New'; ?> Category</h5>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-4">
                        <label for="categoryName" class="form-label fw-bold">Category Name *</label>
                        <input type="text" class="form-control" id="categoryName" name="name" 
                               value="<?php echo $edit_category ? htmlspecialchars($edit_category['name']) : ''; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="categoryDescription" class="form-label fw-bold">Description</label>
                        <input type="text" class="form-control" id="categoryDescription" name="description"
                               value="<?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-info btn-<?php echo $edit_category ? 'warning' : 'primary'; ?> w-100"
                                name="<?php echo $edit_category ? 'update_category' : 'add_category'; ?>">
                            <i class="bi bi-<?php echo $edit_category ? 'pencil-square' : 'plus-circle'; ?>"></i>
                            <?php echo $edit_category ? 'Update' : 'Add'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="card">
            <div class="card-header fw-bold">
                <h5 class="card-title mb-0">All Categories</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
                            while ($category = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                                <tr>
                                    <td><?php echo $category['id']; ?></td>
                                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                                    <td><?php echo htmlspecialchars($category['description']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($category['created_at'])); ?></td>
                                    <td>
                                        <a href="categories.php?edit_id=<?php echo $category['id']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="categories.php?del_id=<?php echo $category['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete this category?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>