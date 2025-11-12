<?php
include "conifg.php";
$_GET["id"] ;
$id= $_GET["id"] ;
$stmt = $conn->prepare("DELETE FROM `products` WHERE `id` = ?");
$stmt->execute([$id]);
header("Location: index.php");
?>