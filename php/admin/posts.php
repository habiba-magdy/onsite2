<?php
// Database connection
require_once '../config/database.php';
include './includes/header.php';
include './includes/sidebar.php';
// Initialize variables
$message = '';
$message_type = '';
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
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap
align-items-center pb-2 mb-3 border-bottom">
<h1 class="h2"> <i class="bi bi-file-text"></i> Posts Management </h1>
<!-- Add New Post Button -->
<a href="addpost.php" class="btn btn-info fw-bold">
<i class="bi bi-plus-circle"></i> Add New Post
</a>
</div> <!-- d-flex -->
</div> <!-- py-4 -->


<!-- Posts Table -->
<div class="card">
<div class="card-header">
<h5 class="card-title mb-0 fw-bold">All Posts</h5>
</div>
<div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-hover">
<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Author</th>
<th>Status</th>
<th>Views</th>
<th>Created</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<!-- Sample Post 1 -->
<tr>
<td>1</td>
<td>
<strong>Welcome to Our Blog</strong>
</td>
<td>General</td>
<td>admin</td>
<td>

<span class="badge bg-success">Published</span>

</td>
<td>156</td>
<td>Jan 15, 2025</td>
<td>

<a href="edit.php?id=1" class="btn btn-sm btn-primary">
<i class="bi bi-pencil"></i> Edit
</a>


<a href="index.php?del_id=1" class="btn btn-sm btn-danger">
<i class="bi bi-trash"></i> Delete
</a>
</td>
</tr>
</tbody>
</table>
</div> <!-- table-responsive -->
</div> <!-- card-body -->
</div> <!-- card -->

</main>
<?php include './includes/footer.php'; ?>