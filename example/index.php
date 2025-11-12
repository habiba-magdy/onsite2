<?php
include "conifg.php";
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
    <h1 class="text-center text-warning">Products</h1>
    <a class="btn btn-primary" href="creat.php">Add to products</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>id</th>
                <th>name</th>
                <th>description</th>
                <th>price</th>
                <th>image</th>
                <th>created_at</th>
                <th>Action</th>

            </tr>
        </thead>

        <tbody>
            <?php
            $stmt = $conn->prepare('SELECT * FROM products ');
            $stmt->execute();
            while($row = $stmt->fetch()) : ?>
            <tr>
                <td><?= $row["id"]?></td>
                <td><?= $row["name"]?></td>
                <td> <?= $row["description"]?></td>
                <td><?= $row["prices"]?></td>
                <td><img src="./upload/<?= $row["image"]?>" width="70px" alt=""></td>
                <td><?= $row["created_at"]?></td>
                <td><a class="btn btn-danger" href="delete.php?id=<?=$row["id"] ?>">Delete</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</body>
</html>