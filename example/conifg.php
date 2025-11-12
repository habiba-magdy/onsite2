<?php

try{
    $conn =new pdo('mysql:host=localhost;dbname=dbphp', 'root', '');
}catch (Exception $e){

      die ("Error: " . $e->getMessage());
}

?>