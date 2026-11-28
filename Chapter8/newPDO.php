<?php
    $dsn = 'mysql:host=localhost;dbname=db_testitcs';
    try{
        $pdo = new PDO($dsn, 'root', '');
        //echo 'Connection successful';
    }catch(PDOException $e){
        echo 'Connection failed: ' . $e->getMessage();
    }
?>