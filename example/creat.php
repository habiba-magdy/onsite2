<?php
include "conifg.php";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $prices = $_POST["prices"];
    $image = $_FILES["image"]["name"];

    $target = "img/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $stmt = $conn->prepare("INSERT INTO products (`name`, `description`,`prices` ,`image`) VALUES (?, ?, ?,?)");
    $stmt->execute([$name, $description,$prices , $image]);

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
    <h1 class="text-center text-warning mt-3">Add Product</h1>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name"placeholder="Product Name" class="form-control"><br><br>
        <input type="text" name="description" placeholder="Product Description" class="form-control"><br><br>
        <input type="number" name="prices" placeholder="Product Prices" class="form-control"><br><br>
        <input type="file" name="image" class="form-control"><br><br>
        <button type="submit" name="submit" class="btn btn-info">Add Product</button>
    </form>
    </div>
</body>
</html>